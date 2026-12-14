<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\Models\WoHdr;
use App\Models\WoDtl;

class WoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $latestPeriod = DB::table('tperiode')
            ->where('braco', Auth::user()->cabang)
            ->orderByDesc('periode')
            ->first();

        $periodClosed = $latestPeriod && $latestPeriod->status === 'C';

        return view('production.work_order.wo_index', compact('periodClosed'));
    }

    public function datatable(Request $request)
    {
        $baseQuery = DB::table('tworkh as w')->where('w.braco', Auth::user()->cabang);
        $recordsTotal = (clone $baseQuery)->count();

        $query = (clone $baseQuery)->select([
            'w.woid', 'w.braco', 'w.formc', 'w.wonum', 'w.wodat', 'w.reffc', 'w.refno',
            'w.reqby', 'w.sorfc', 'w.sorno', 'w.cusna', 'w.created_at',
        ]);

        $search = trim((string) $request->input('search.value', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('w.wonum', 'like', "%{$search}%")
                    ->orWhere('w.refno', 'like', "%{$search}%")
                    ->orWhere('w.reqby', 'like', "%{$search}%")
                    ->orWhere('w.sorno', 'like', "%{$search}%")
                    ->orWhere('w.cusna', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count();
        $orderColumns = [0 => 'w.wonum', 1 => 'w.wodat', 2 => 'w.refno', 3 => 'w.reqby', 4 => 'w.sorno', 5 => 'w.cusna', 7 => 'w.created_at'];
        $orders = $request->input('order', []);
        if (empty($orders)) {
            $orders = [['column' => 1, 'dir' => 'desc'], ['column' => 0, 'dir' => 'desc']];
        }
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $length = $length === -1 ? 100 : max(1, min($length, 100));
        $periodClosed = DB::table('tperiode')->where('braco', Auth::user()->cabang)
            ->orderByDesc('periode')->value('status') === 'C';

        foreach ($orders as $order) {
            $column = $orderColumns[(int) ($order['column'] ?? -1)] ?? null;
            if ($column) {
                $query->orderBy($column, ($order['dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc');
            }
        }

        $data = $query->orderBy('w.wodat', 'desc')->orderBy('w.wonum', 'desc')
            ->skip($start)->take($length)->get()->map(function ($w) use ($periodClosed) {
                $woid = e($w->woid);
                $actions = '';
                if (!$periodClosed && $w->braco === Auth::user()->cabang) {
                    $actions = '<a href="' . route('wo.printWo', $woid) . '" class="badge bg-success" title="Print"><i class="bi bi-file-earmark-arrow-down"></i></a> '
                        . '<a href="' . route('wo.detail', $woid) . '" class="badge bg-primary" title="Detail"><i class="bi bi-info-circle"></i></a> '
                        . '<a href="' . route('wo.edit', $woid) . '" class="badge bg-warning" title="Edit"><i class="bi bi-pencil"></i></a> '
                        . '<form id="delete-inv-' . $woid . '" action="' . route('wo.delete', $woid) . '" method="POST" style="display:inline">'
                        . csrf_field() . method_field('DELETE')
                        . '<a class="badge bg-danger btn-delete-inv" data-woid="' . $woid . '" title="Delete" style="cursor:pointer"><i class="bi bi-trash"></i></a></form>';
                }

                return [
                    'wonum' => e($w->wonum ?: '-'),
                    'wodat' => $w->wodat ? Carbon::parse($w->wodat)->format('d/m/Y') : '-',
                    'reqby' => e($w->reqby ?: '-'),
                    'sorno' => e(trim(($w->sorfc ?? '') . ($w->sorno ?? '')) ?: '-'),
                    'cusna' => e($w->cusna ?: '-'),
                    'created_at' => $w->created_at ? Carbon::parse($w->created_at)->format('d/m/Y H:i:s') : '-',
                    'action' => $actions,
                ];
            });

        return response()->json(['draw' => (int) $request->input('draw', 0), 'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered, 'data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(request $request)
    {
        $minDate = null;

        $periodeAktif = DB::table('tperiode')
            ->where('braco', auth()->user()->cabang)
            ->where('status', 'O')
            ->orderBy('periode', 'desc')
            ->first();

        if ($periodeAktif) {
            $priod = $periodeAktif->periode;
            $year = substr($periodeAktif->periode, 0, 4);
            $month = substr($periodeAktif->periode, 4, 2);
            $minDate = "$year-$month-01";
        }

        $branches = DB::table('mbranches')->get();

        $costc = DB::table('mcost_tbl')->get();
        $oldOprons = array_values(array_filter((array) old('opron', [])));
        $oldProducts = $oldOprons
            ? DB::table('mpromas')->whereIn('opron', $oldOprons)->get()->keyBy('opron')
            : collect();

        return view('production.work_order.wo_create', compact('periodeAktif', 'minDate', 'branches', 'costc', 'oldProducts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge(['wonum' => strtoupper(trim((string) $request->input('wonum')))]);
        $request->validate([
            'wonum' => ['required', 'string', 'max:20', function ($attribute, $value, $fail) use ($request) {
                $exists = DB::table('tworkh')->where('wonum', $value)->exists();
                if ($exists) $fail('Nomor Work Order sudah pernah digunakan. Silakan gunakan nomor lain.');
            }],
        ], ['wonum.required' => 'Nomor Work Order wajib diisi.']);

        DB::beginTransaction();

        try {
            $braco = $request->braco ?? auth()->user()->cabang;
            $formc = 'WO';
            $wodat = $request->wodat;
            $wonum      = trim($request->wonum);
            $woid       = $braco . $formc . $wonum;
            $bracoformc = $braco . $formc;
            $reffc = trim((string) $request->reffc);
            $refno = trim((string) $request->refno);
            $reqbr = trim((string) $request->reqbr);

            if (filled($reffc)) {
                $parts = array_filter([$reffc, $refno, $reqbr], fn($v) => filled($v));
                $reqby = !empty($parts) ? implode('/', $parts) : null;
            } else {
                $reqby = filled($refno) ? $refno : null;
            }

            // Simpan header
            WoHdr::create([
                'woid'       => $woid,
                'bracoformc' => $bracoformc,
                'braco'      => $braco,
                'formc'      => $formc,
                'wonum'      => $wonum,
                'wodat'      => $wodat,
                'priod'      => $request->priod,
                'reqbr'      => $request->reqbr,
                'ppose'      => $request->ppose,
                'reffc'      => $request->reffc,
                'refno'      => $request->refno,
                'reqby'      => $reqby,
                'reqdt'      => $request->reqdt,
                'cusna'      => $request->cusna,
                'sorfc'      => $request->sorfc,
                'sorno'      => $request->sorno,
                'costc'      => $request->costc,
                'fdate'      => $request->fdate,
                'noteh'      => $request->noteh,
                'created_at' => now(),
                'created_by' => Auth::user()->name,
                'updated_at' => now(),
                'updated_by' => Auth::user()->name,
            ]);

            // Loop tiap detail barang
            foreach ($request->opron as $i => $useOpron) {
                WoDtl::create([
                    'woid'  => $woid,
                    'braco' => $braco,
                    'formc' => $formc,
                    'wonum' => $wonum,
                    'outpr' => $useOpron,
                    'outqt' => $request->outqt[$i],
                    'stdqu' => $request->stdqu[$i],
                    'noted' => $request->noted[$i],
                ]);
            }

            DB::commit();

            return redirect()->route('wo.index')->with('success', "Data WO \"$woid\" berhasil disimpan.");
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal simpan WO:', ['error' => $e->getMessage()]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $wo = WoHdr::with('wodtls.mpromas')->findOrFail($id);

        return view('production.work_order.wo_detail', compact('wo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $wo = WoHdr::with('wodtls.mpromas')->findOrFail($id);

        return view('production.work_order.wo_edit', compact('wo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::beginTransaction();

        try {
            $woid = $request->braco . $request->formc . $request->wonum;

            // update header
            WoHdr::where('woid', $woid)->update([
                'noteh' => $request->noteh,
                'updated_at' => now(),
                'updated_by' => Auth::user()->name,
            ]);

            // hapus detail
            WoDtl::where('woid', $woid)->delete();

            // Loop tiap detail barang
            foreach ($request->opron as $i => $useOpron) {
                WoDtl::create([
                    'woid' => $woid,
                    'braco' => $request->braco,
                    'formc' => $request->formc,
                    'wonum' => $request->wonum,
                    'outpr' => $useOpron,
                    'outqt' => $request->outqt[$i],
                    'stdqu' => $request->stdqu[$i],
                    'noted' => $request->noted[$i],
                ]);
            }

            DB::commit();
            return redirect()->route('wo.index')->with('success', "Data Work Order \"$woid\" berhasil dirubah.");
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal ubah Work Order:', ['error' => $e->getMessage()]);
            return back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan saat mengubah: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $wo = WoHdr::where('woid', $id)->firstOrFail();
            $wo->wodtls()->delete();
            $wo->delete();

            return redirect()->route('wo.index')
                ->with('success', 'Data Work Order "'.$id.'" berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('wo.index')
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    
    public function getRa($braco)
    {
        $ra = DB::table('tsreqh')
            ->where('braco', $braco)
            ->orderBy('reqno', 'desc')
            ->get();

        return response()->json($ra);
    }

    public function getBarangByRA($bpbid)
    {
        $data = DB::table('tsreqd')
            ->join('mpromas', 'mpromas.opron', '=', 'tsreqd.opron')
            ->where('tsreqd.bpbid', $bpbid)
            ->whereColumn('tsreqd.qtyta', '<', 'tsreqd.rqqty')
            ->select(
                'tsreqd.opron',
                'tsreqd.rqqty',
                'mpromas.prona',
                'mpromas.stdqu'
            )
            ->get();

        return response()->json($data);
    }
}
