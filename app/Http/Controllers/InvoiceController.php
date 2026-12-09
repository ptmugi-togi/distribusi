<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use illuminate\Support\Facades\Log;
use Carbon\Carbon;

use App\Models\Mvendor;
use App\Models\InvoiceHdr;
use App\Models\InvoiceDtl;
use App\Models\Mpromas;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('purchasing.invoice.invoice_index');
    }

    public function datatable(Request $request)
    {
        $baseQuery = DB::table('tsupih_tbl as i')
            ->leftJoin('mvendor_tbl as v', 'i.supno', '=', 'v.supno');

        $recordsTotal = DB::table('tsupih_tbl')->count();
        $query = (clone $baseQuery)->select([
            'i.invno',
            'i.invdt',
            'i.duedt',
            'i.rinum',
            'i.created_at',
            'v.supna as supplier_name',
        ]);

        $search = trim((string) $request->input('search.value', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('i.invno', 'like', "%{$search}%")
                    ->orWhere('v.supna', 'like', "%{$search}%")
                    ->orWhere('i.rinum', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count('i.invno');

        $orderColumns = [
            0 => 'v.supna',
            1 => 'i.invno',
            2 => 'i.invdt',
            3 => 'i.duedt',
            4 => 'i.rinum',
            6 => 'i.created_at',
        ];
        $orderIndex = (int) $request->input('order.0.column', 6);
        $orderBy = $orderColumns[$orderIndex] ?? 'i.created_at';
        $direction = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $length = $length === -1 ? 100 : max(1, min($length, 100));

        $rows = $query->orderBy($orderBy, $direction)
            ->skip($start)
            ->take($length)
            ->get();

        $data = $rows->map(function ($row) {
            return [
                'supplier_name' => $row->supplier_name ?? '-',
                'invno' => $row->invno,
                'invdt' => $row->invdt ? Carbon::parse($row->invdt)->format('d/m/Y') : '-',
                'duedt' => $row->duedt ? Carbon::parse($row->duedt)->format('d/m/Y') : '-',
                'rinum' => $row->rinum ? 'RI ' . $row->rinum : '-',
                'action' => view('purchasing.invoice.invoice_action', ['invno' => $row->invno])->render(),
                'created_at' => $row->created_at ? Carbon::parse($row->created_at)->format('d/m/Y H:i:s') : '-',
            ];
        });

        return response()->json([
            'draw' => (int) $request->input('draw', 0),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function getRinumBySupplier($supno)
    {
        $data = DB::table('tbolh')
            ->select('rinum', 'blnum', 'bldat')
            ->where('supno', $supno)
            ->orderByDesc('bldat')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function getPoBySupplier($supno)
    {
        $poList = DB::table('pohdr_tbl')
            ->select('pono')
            ->where('supno', $supno)
            ->orderBy('pono')
            ->get();

        if ($poList->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada PO untuk supplier ini.'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $poList
        ]);
    }

    // ambil data product po berdasarkan pono
    public function getItemsByPo($pono)
    {
        $items = DB::table('podtl_tbl as d')
            ->join('mpromas as m', 'd.opron', '=', 'm.opron')
            ->select('d.opron', 'm.prona', 'd.poqty', 'd.inqty', 'd.stdqu', 'd.price')
            ->where('d.pono', $pono)
            ->get();

        if ($items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data barang untuk PO ini.'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $items
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userBraco = Auth::user()->cabang;
        $defaultPpn = DB::table('mtaxes')
            ->where('braco', $userBraco)
            ->value('taxes') ?? 0;
        $vendors = Mvendor::select('supno','supna', 'vgrp', 'topay')->orderBy('supno')->get();
        $po = DB::table('pohdr_tbl')->select('pono','supno')->where('supno', '!=', '')->orderBy('pono')->get();
        $hsnList = DB::table('mhsno_tbl')
            ->select('*')
            ->orderBy('hsn')
            ->get();

        $crates = DB::table('mcurco_tbl')->pluck('crate', 'curco');
        return view('purchasing.invoice.invoice_create', compact('userBraco', 'defaultPpn', 'vendors', 'po', 'hsnList', 'crates'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'invno' => 'required|unique:tsupih_tbl,invno',
        ], [
            'invno.unique' => 'Nomor Invoice sudah ada',
        ]);

        DB::beginTransaction();

        try {
            // simpan ke header
            $headerId = DB::table('tsupih_tbl')->insertGetId([
                'supno'     => $request->supno,
                'invno'     => $request->invno,
                'invdt'     => $request->invdt,
                'duedt'     => $request->duedt,
                'prcba'     => $request->prcba,
                'curco'     => $request->curco,
                'tfreight'  => $request->tfreight ?? 0,
                'taxno'     => $request->taxno,
                'amount'    => $request->amount ?? 1,
                'crate'     => (float) ($request->crate ?? 1),
                'blnum'     => $request->blnum,
                'rinum'     => $request->rinum,
                'braco'     => $request->braco,
                'formc'     => $request->formc,
                'created_at'=> now(),
                'created_by'=> Auth::user()->name,
                'updated_at'=> now(),
                'updated_by'=> Auth::user()->name,
                'user_id'   => Auth::id(),
            ]);

            // simpan ke detail
            $oprons = $request->opron ?? [];
            foreach ($oprons as $i => $opron) {
                $pono   = $request->pono[$i] ?? null;
                $inqty  = (float) str_replace(',', '', $request->inqty[$i] ?? 0);
                $poqty  = $request->poqty[$i] ?? null;
                $inprc = (float) str_replace(',', '', $request->inprc[$i] ?? 0);
                $ewprc = ($request->potype === 'PI') ? $inprc : (float) str_replace(',', '', $request->ewprc[$i] ?? 0);

                DB::table('tsupid_tbl')->insert([
                    'invno'     => $request->invno,
                    'pono'      => $pono,
                    'potyp'     => $request->potype,
                    'opron'     => $opron,
                    'inqty'     => $inqty,
                    'stdqt'     => $request->stdqt[$i] ?? 0,
                    'inprc'     => $inprc,
                    'inamt'     => $inqty * $inprc,
                    'curco'     => $request->curco,
                    'ewprc'     => $ewprc,
                    'fobch'     => $request->fobch[$i] ?? 0,
                    'frcst'     => $request->frcst[$i] ?? 0,
                    'incst'     => $request->incst[$i] ?? 0,
                    'hsn'       => $request->hsn[$i] ?? null,
                    'bm'        => $request->bm[$i] ?? 0,
                    'ppn'       => $request->ppn[$i] ?? 0,
                    'ppnbm'     => $request->ppnbm[$i] ?? 0,
                    'pph'       => $request->pph[$i] ?? 0,
                ]);

                // update inqty ke tabel podtl_tbl
                if ($inqty !== null && $pono && $opron) {
                    DB::table('podtl_tbl')
                        ->where('pono', $pono)
                        ->where('opron', $opron)
                        ->update([
                            'inqty' => $inqty,
                        ]);
                }
            }
            
            DB::commit();

            return redirect()
                ->route('invoice.index')
                ->with('success', 'Data Invoice berhasil disimpan!');
        } catch (\Throwable $th) {
            DB::rollBack();

            // Log error 
            \Illuminate\Support\Facades\Log::error('Gagal simpan invoice: ' . $th->getMessage());

            return back()
                ->with('error', 'Gagal menyimpan data invoice: ' . $th->getMessage());
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $invoice = InvoiceHdr::with(['vendor'])->findOrFail($id);
        $invoice->details = DB::table('tsupid_tbl as d')
            ->leftJoin('podtl_tbl as p', function ($join) {
                $join->on('d.pono', '=', 'p.pono')
                    ->on('d.opron', '=', 'p.opron');
            })
            ->leftJoin('mpromas as m', 'd.opron', '=', 'm.opron')
            ->leftJoin('mhsno_tbl as h', 'd.hsn', '=', 'h.hsn')
            ->where('d.invno', $invoice->invno)
            ->select(
                'd.*',
                'p.price',
                'p.netpr',
                'p.stdqu',
                'p.poqty',
                'm.prona',
                'h.descr as hsn_descr'
            )
            ->get();
        
        return view('purchasing.invoice.invoice_detail', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $invoice = InvoiceHdr::with('vendor')->where('invno', $id)->firstOrFail();
        
        $braco = $invoice->braco ?? Auth::user()->cabang;
        $defaultPpn = DB::table('mtaxes')
            ->where('braco', $braco)
            ->value('taxes') ?? 0;

        $details = DB::table('tsupid_tbl as d')
            ->leftJoin('podtl_tbl as p', function ($join) {
                $join->on('d.pono', '=', 'p.pono')
                    ->on('d.opron', '=', 'p.opron');
            })
            ->select(
                'd.*',
                'p.poqty',
                'p.stdqu',
                'p.netpr',
                'p.hsn as pohsn'
            )
            ->where('d.invno', $id)
            ->get();

        // data untuk select2
        $vendors = Mvendor::select('supno', 'supna')->orderBy('supno')->get();
        $po = DB::table('pohdr_tbl')
            ->select('pono', 'supno')
            ->whereNotNull('supno')
            ->orderBy('pono')
            ->get();
        $hsnList = DB::table('mhsno_tbl')
            ->select('*')
            ->orderBy('hsn')
            ->get();

        return view('purchasing.invoice.invoice_edit', compact('invoice', 'defaultPpn', 'details', 'vendors', 'po', 'hsnList'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $grandTotal = 0;
            $potyp = $request->potyp ?? $request->potype ?? DB::table('tsupid_tbl')->where('invno', $id)->value('potyp');

            foreach ($request->pono ?? [] as $i => $pono) {
                $opron = $request->opron[$i] ?? null;
                $inqty = (float) str_replace(',', '', $request->inqty[$i] ?? 0);
                $inprc = (float) str_replace(',', '', $request->inprc[$i] ?? 0);
                $inamt = $inqty * $inprc;

                $ewprc = ($potyp === 'PI') ? $inprc : (float) str_replace(',', '', $request->ewprc[$i] ?? 0);

                $ppn   = (float) str_replace(',', '.', $request->ppn[$i] ?? 0);
                $ppnbm = (float) str_replace(',', '.', $request->ppnbm[$i] ?? 0);
                $pph   = (float) str_replace(',', '.', $request->pph[$i] ?? 0);

                $nominalPpn   = $inamt * ($ppn / 100);
                $nominalPpnbm = $inamt * ($ppnbm / 100);
                $nominalPph   = $inamt * ($pph / 100);

                $grandTotal += ($inamt + $nominalPpn + $nominalPpnbm + $nominalPph);

                $payload = [
                    'pono'   => $pono,
                    'opron'  => $opron,
                    'inqty'  => $inqty,
                    'stdqt'  => $request->stdqt[$i] ?? '',
                    'inprc'  => $inprc,
                    'inamt'  => $inamt,
                    'ewprc'  => $ewprc,
                    'fobch'  => isset($request->fobch[$i]) ? (float) str_replace(',', '', $request->fobch[$i]) : null,
                    'frcst'  => isset($request->frcst[$i]) ? (float) str_replace(',', '', $request->frcst[$i]) : null,
                    'incst'  => isset($request->incst[$i]) ? (float) str_replace(',', '', $request->incst[$i]) : null,
                    'hsn'    => $request->hsn[$i] ?? null,
                    'bm'     => isset($request->bm[$i]) ? (float) str_replace(',', '.', $request->bm[$i]) : null,
                    'ppn'    => $ppn,
                    'ppnbm'  => $ppnbm,
                    'pph'    => $pph,
                ];

                $id_su = $request->id_su[$i] ?? null;

                if ($id_su) {
                    $updated = DB::table('tsupid_tbl')
                        ->where('id_su', $id_su)
                        ->where('invno', $id)
                        ->update($payload);

                    if ($updated === 0) {
                        DB::table('tsupid_tbl')
                            ->where('invno', $id)
                            ->where('pono', $pono)
                            ->where('opron', $opron)
                            ->update($payload);
                    }
                } else {
                    $payload = array_merge($payload, [
                        'invno' => $id,
                        'potyp' => $potyp,
                        'curco' => $request->curco,
                    ]);
                    DB::table('tsupid_tbl')->insert($payload);
                }

                if ($pono && $opron) {
                    DB::table('podtl_tbl')
                        ->where('pono', $pono)
                        ->where('opron', $opron)
                        ->update(['inqty' => $inqty]);
                }
            }

            DB::table('tsupih_tbl')
                ->where('invno', $id)
                ->update([
                    'amount'     => $grandTotal,
                    'updated_at' => now(),
                    'updated_by' => Auth::user()->name,
                ]);

            Log::info('Update invoice', [
                'invno'        => $id,
                'total_amount' => $grandTotal,
            ]);

            DB::commit();
            return redirect()->route('invoice.index')
                ->with('success', "Invoice $id berhasil diperbarui!");
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Gagal update invoice: ' . $th->getMessage());
            return back()->with('error', 'Gagal update invoice: ' . $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();

        try {
            $invoice = DB::table('tsupih_tbl')->where('invno', $id)->first();
            if (!$invoice) {
                return redirect()
                    ->route('invoice.index')
                    ->with('error', "Invoice dengan nomor $id tidak ditemukan.");
            }

            DB::table('tsupid_tbl')->where('invno', $id)->delete();

            DB::table('tsupih_tbl')->where('invno', $id)->delete();

            DB::commit();

            return redirect()
                ->route('invoice.index')
                ->with('success', "Invoice $id berhasil dihapus!");
        } catch (\Throwable $th) {
            DB::rollBack();

            \Log::error("Gagal menghapus invoice $id: " . $th->getMessage());

            return redirect()
                ->route('invoice.index')
                ->with('error', "Gagal menghapus invoice: " . $th->getMessage());
        }
    }
}
