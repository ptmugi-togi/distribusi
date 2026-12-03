<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\TpoHdr;
use App\Models\TpoDtl;
use App\Models\Mvendor;
use App\Models\Mpromas;
use App\Models\Mcurco;

class TpoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tpohdr = TpoHdr::with(['vendor', 'tpodtl'])
                    ->orderBy('podat','desc')
                    ->get();
        return view('purchasing.tpo.tpohdr', compact('tpohdr'));
    }

    public function getCurrencyRate($curco)
    {
        $currency = Mcurco::find($curco);

        if ($currency) {
            return response()->json([
                'success' => true,
                'crate' => $currency->crate,
            ]);
        }

        return response()->json(['success' => false], 404);
    }

    public function getVendorsByPotype($potype)
    {
        $vgrp = ($potype === 'Import') ? 'I' : 'L';

        $vendors = Mvendor::where('vgrp', $vgrp)
                        ->select('supno', 'supna', 'topay')
                        ->get();

        return response()->json([
            'success' => true,
            'data' => $vendors
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vendors = Mvendor::select('supno','supna')->orderBy('supno')->get();
        $products = Mpromas::select('opron','prona','stdqu')->orderBy('opron')->get();
        $currencies = Mcurco::select('curco')->get();

        $priod = null;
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

        return view('purchasing.tpo.tpo_create', compact('vendors', 'products', 'currencies', 'minDate'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pono' => 'required|unique:pohdr_tbl,pono',
            'formc' => 'required|in:PO,PI,PN',
            'stamp' => 'nullable|numeric',
            'podat' => 'required|date|after_or_equal:today',
        ], [
            'pono.required' => 'Nomor PO harus diisi',
            'pono.unique'   => 'Nomor PO sudah ada',
        ]);

        $gramt = 0;
        $detailsToInsert = [];

        if ($request->has('opron')) {
            foreach ($request->opron as $i => $opron) {
                $price = floatval($request->price[$i] ?? 0);
                $qty   = floatval($request->poqty[$i] ?? 0);
                $berat = floatval($request->weigh[$i] ?? 0);

                $lineGross = $price * $qty;
                $discType  = $request->odisc_type[$i] ?? 'percent';
                $odisp     = floatval($request->odisp[$i] ?? 0);
                $odisa    = floatval($request->odisa[$i] ?? 0);

                if ($discType === 'percent') {
                    $odisp = min(100, max(0, $odisp));
                    $odisa = round($lineGross * ($odisp / 100), 2);
                } else {
                    $odisa = min($lineGross, max(0, $odisa));
                    $odisp = ($lineGross > 0) ? round(($odisa / $lineGross) * 100, 4) : 0;
                }

                $netpr = round(max(0, $lineGross - $odisa), 2);
                $gramt += $netpr;

                $detailsToInsert[] = [
                    'pono'   => $request->pono,
                    'formc'  => $request->formc,
                    'supno'  => $request->supno,
                    'opron'  => $opron,
                    'poqty'  => $qty,
                    'stdqu'  => $request->stdqu[$i] ?? null,
                    'price'  => $price,
                    'netpr'  => $netpr,
                    'berat'  => $berat,
                    'odisp'  => $odisp,
                    'odisa' => $odisa,
                    'edeld'  => $request->edeld[$i] ?? null,
                    'earrd'  => $request->earrd[$i] ?? null,
                    'hsn'    => $request->hsn[$i] ?? null,
                    'bm'     => $request->bm[$i] ?? null,
                    'pphd'   => $request->pphd[$i] ?? null,
                    'noted'  => $request->noted[$i] ?? null,
                ];
            }
        }

        $gramt = round($gramt, 2);

        $hdrDiscType = $request->hdisc_type ?? 'percent';
        $diper = floatval($request->diper ?? 0);
        $diamt = floatval($request->diamt ?? 0);

        if ($hdrDiscType === 'percent') {
            $diper = min(100, max(0, $diper));
            $diamt = round($gramt * ($diper / 100), 2);
        } else {
            $diamt = min($gramt, max(0, $diamt));
            $diper = ($gramt > 0) ? round(($diamt / $gramt) * 100, 4) : 0;
        }

        $HeaderData = $request->only([
            'pono',
            'formc',
            'podat',
            'potype',
            'topay',
            'tdesc',
            'curco',
            'shvia',
            'sconp',
            'delco',
            'braco',
            'vatax',
            'stamp',
            'noteh',
            'supno', 
            'currency_rate',
            'freight_cost',
        ]);

        $HeaderData['gramt'] = $gramt;
        $HeaderData['diper'] = $diper;
        $HeaderData['diamt'] = $diamt;

        if (empty($HeaderData['curco'])) {
            $HeaderData['curco'] = 'IDR';
        }

        if (empty($request->currency_rate)) {
            $currency = Mcurco::find($request->curco);
            $HeaderData['currency_rate'] = $currency ? $currency->crate : 1;
        }

        $HeaderData['user_id'] = Auth::id();
        $HeaderData['created_by'] = Auth::user()->name;
        $HeaderData['updated_by'] = Auth::user()->name;

        $header = Tpohdr::create($HeaderData);

        if ($header && !empty($detailsToInsert)) {
            foreach ($detailsToInsert as $detailData) {
                Tpodtl::create($detailData);
            }
        }

        return redirect()->route('tpo.index')->with('success', 'Data PO "' . $header->pono . '" berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tpohdr = Tpohdr::with(['tpodtl.mpromas', 'vendor'])->findOrFail($id);

        return view('purchasing.tpo.tpo_detail', compact('tpohdr'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tpohdr = Tpohdr::with('tpodtl.mpromas')->findOrFail($id);
        $vendors = Mvendor::select('supno', 'supna', 'topay')->orderBy('supno')->get();
        $products = Mpromas::select('opron', 'prona', 'stdqu')->orderBy('opron')->get();

        return view('purchasing.tpo.tpo_edit', compact('tpohdr', 'vendors', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'formc' => 'required|in:PO,PI,PN',
            'stamp' => 'nullable|numeric',
            'podat' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $id, &$tpohdr) {
            $tpohdr = Tpohdr::findOrFail($id);

            $gramt = 0;
            $processedDetails = [];

            if ($request->has('opron')) {
                foreach ($request->opron as $i => $opron) {
                    $price = floatval($request->price[$i] ?? 0);
                    $qty   = floatval($request->poqty[$i] ?? 0);
                    $berat = floatval($request->weigh[$i] ?? 0);
                    $idpo  = $request->idpo[$i] ?? null;

                    $lineGross = $price * $qty;
                    $discType  = $request->odisc_type[$i] ?? 'percent';
                    $odisp     = floatval($request->odisp[$i] ?? 0);
                    $odisa    = floatval($request->odisa[$i] ?? 0);

                    if ($discType === 'percent') {
                        $odisp = min(100, max(0, $odisp));
                        $odisa = round($lineGross * ($odisp / 100), 2);
                    } else {
                        $odisa = min($lineGross, max(0, $odisa));
                        $odisp = ($lineGross > 0) ? round(($odisa / $lineGross) * 100, 4) : 0;
                    }

                    $netpr = round(max(0, $lineGross - $odisa), 2);
                    $gramt += $netpr;

                    $processedDetails[] = [
                        'idpo' => $idpo,
                        'data' => [
                            'pono'   => $tpohdr->pono,
                            'formc'  => $request->formc,
                            'supno'  => $request->supno,
                            'opron'  => $opron,
                            'poqty'  => $qty,
                            'stdqu'  => $request->stdqu[$i] ?? null,
                            'price'  => $price,
                            'netpr'  => $netpr,
                            'berat'  => $berat,
                            'odisp'  => $odisp,
                            'odisa' => $odisa,
                            'edeld'  => $request->edeld[$i] ?? null,
                            'earrd'  => $request->earrd[$i] ?? null,
                            'hsn'    => $request->hsn[$i] ?? null,
                            'bm'     => $request->bm[$i] ?? null,
                            'pphd'   => $request->pphd[$i] ?? null,
                            'noted'  => $request->noted[$i] ?? null,
                        ],
                    ];
                }
            }

            $gramt = round($gramt, 2);

            $hdrDiscType = $request->hdisc_type ?? 'percent';
            $diper = floatval($request->diper ?? 0);
            $diamt = floatval($request->diamt ?? 0);

            if ($hdrDiscType === 'percent') {
                $diper = min(100, max(0, $diper));
                $diamt = round($gramt * ($diper / 100), 2);
            } else {
                $diamt = min($gramt, max(0, $diamt));
                $diper = ($gramt > 0) ? round(($diamt / $gramt) * 100, 4) : 0;
            }

            $tpohdr->fill($request->only([
                'formc',
                'podat',
                'potype',
                'topay',
                'tdesc',
                'curco',
                'shvia',
                'sconp',
                'delco',
                'braco',
                'vatax',
                'stamp',
                'noteh',
                'supno',
                'currency_rate',
                'freight_cost',
            ]));

            if (empty($tpohdr->curco)) {
                $tpohdr->curco = 'IDR';
            }

            if (empty($request->currency_rate)) {
                $currency = Mcurco::find($tpohdr->curco);
                $tpohdr->currency_rate = $currency ? $currency->crate : 1;
            }

            $tpohdr->gramt      = $gramt;
            $tpohdr->diper      = $diper;
            $tpohdr->diamt      = $diamt;
            $tpohdr->updated_by = Auth::user()->name ?? null;
            $tpohdr->save();

            $existingIds  = $tpohdr->tpodtl()->pluck('idpo')->toArray();
            $submittedIds = array_filter($request->idpo ?? []);
            $toDelete     = array_diff($existingIds, $submittedIds);

            if (!empty($toDelete)) {
                Tpodtl::whereIn('idpo', $toDelete)->delete();
            }

            foreach ($processedDetails as $item) {
                if (!empty($item['idpo'])) {
                    $detail = Tpodtl::find($item['idpo']);
                    if ($detail) {
                        $detail->update($item['data']);
                    }
                } else {
                    Tpodtl::create($item['data']);
                }
            }
        });

        return redirect()->route('tpo.index')
            ->with('success', 'Data PO "' . $tpohdr->pono . '" berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Tpodtl::where('pono', $id)->delete();

        Tpohdr::destroy($id);

        return redirect()->route('tpo.index')->with('success', 'Data PO berhasil dihapus');
    }
}
