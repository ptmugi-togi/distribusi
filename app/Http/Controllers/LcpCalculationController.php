<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class LcpCalculationController extends Controller
{
    private function invoiceQuery()
    {
        return DB::table('tsupih_tbl as i')
            ->leftJoin('tbolh as b', function ($join) {
                $join->on('i.rinum', '=', 'b.rinum')
                    ->on('i.braco', '=', 'b.braco')
                    ->on('i.formc', '=', 'b.formc');
            })
            ->leftJoin('mvendor_tbl as v', 'i.supno', '=', 'v.supno')
            ->select(
                'i.braco',
                'i.formc',
                'i.rinum',
                'i.invno',
                'i.frate',
                'i.sts01',
                'i.supno',
                'v.supna',
                'i.blnum',
                'b.fkdate'
            );
    }

    public function index()
    {
        return view('purchasing.lcp_calculation.lcp_calculation_index');
    }

    public function data()
    {
        return datatables()->of($this->invoiceQuery())
            ->addColumn('ri_no', fn ($row) => trim(($row->formc ?? '') . ' ' . ($row->rinum ?? '')))
            ->filterColumn('ri_no', function ($query, $keyword) {
                $query->whereRaw("CONCAT(i.formc, i.rinum) LIKE ?", ['%' . $keyword . '%']);
            })
            ->orderColumn('ri_no', 'i.rinum $1')
            ->editColumn('supna', fn ($row) => $row->supna ?: '-')
            ->editColumn('blnum', fn ($row) => $row->blnum ?: '-')
            ->editColumn('fkdate', fn ($row) => $row->fkdate ? Carbon::parse($row->fkdate)->format('d/m/Y') : '-')
            ->editColumn('frate', fn ($row) => $row->frate !== null ? 'Rp ' . number_format((float) $row->frate, 2, ',', '.') : '-')
            ->addColumn('action', function ($row) {
                $url = route('lcp_calculation.edit', [
                    'braco' => $row->braco,
                    'formc' => $row->formc,
                    'rinum' => $row->rinum,
                ]);

                return '<a href="' . e($url) . '" class="badge bg-warning" data-tooltip="true" data-bs-placement="top" title="Edit LCP"><i class="bi bi-pencil"></i></a>';
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    public function create(Request $request)
    {
        $selected = null;
        $invoices = collect();
        $selectedKey = $request->query('ri');

        $availableRis = DB::table('tbolh as b')
            ->leftJoin('mvendor_tbl as v', 'b.supno', '=', 'v.supno')
            ->where(function ($query) {
                $query->whereNull('b.sts02')->orWhereRaw("TRIM(b.sts02) <> 'D'");
            })
            ->select('b.braco', 'b.formc', 'b.rinum', 'b.blnum', 'b.shpln', 'b.vesel', 'b.supno', 'v.supna')
            ->selectRaw("CONCAT(b.braco, '|', b.formc, '|', b.rinum) as ri_key")
            ->distinct()
            ->orderByDesc('b.rinum')
            ->get();

        if ($selectedKey) {
            [$braco, $formc, $rinum] = array_pad(explode('|', $selectedKey, 3), 3, null);
            if ($braco !== null && $formc !== null && $rinum !== null) {
                $selected = DB::table('tbolh as b')
                    ->leftJoin('mvendor_tbl as v', 'b.supno', '=', 'v.supno')
                    ->where('b.braco', $braco)
                    ->where('b.formc', $formc)
                    ->where('b.rinum', $rinum)
                    ->select('b.*', 'v.supna')
                    ->first();

                if ($selected) {
                    $invoices = DB::table('tsupih_tbl')
                        ->where('braco', $braco)
                        ->where('formc', $formc)
                        ->where('rinum', $rinum)
                        ->orderBy('invno')
                        ->get(['invno', 'frate', 'curco']);
                }
            }
        }

        return view('purchasing.lcp_calculation.lcp_calculation_create', compact('availableRis', 'selected', 'invoices', 'selectedKey'));
    }

    public function edit(string $braco, string $formc, string $rinum)
    {
        $ri = DB::table('tbolh as b')
            ->leftJoin('mvendor_tbl as v', 'b.supno', '=', 'v.supno')
            ->where('b.braco', $braco)
            ->where('b.formc', $formc)
            ->where('b.rinum', $rinum)
            ->select('b.*', 'v.supna')
            ->first();

        abort_if(!$ri, 404);

        $invoices = DB::table('tsupih_tbl')
            ->where('braco', $braco)
            ->where('formc', $formc)
            ->where('rinum', $rinum)
            ->orderBy('invno')
            ->get(['invno', 'frate', 'curco']);

        return view('purchasing.lcp_calculation.lcp_calculation_edit', compact('ri', 'invoices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'braco' => ['required', 'string', 'max:20'],
            'formc' => ['required', 'string', 'max:20'],
            'rinum' => ['required', 'string', 'max:30'],
            'fkdate' => ['required', 'date'],
            'frate' => ['required', 'string', 'max:100'],
        ], [
            'fkdate.required' => 'Tanggal LCP harus diisi.',
            'frate.required' => 'Kurs LCP harus diisi.',
        ]);

        $rateInput = trim($validated['frate']);
        $rate = str_contains($rateInput, ',')
            ? str_replace(',', '.', str_replace('.', '', $rateInput))
            : str_replace(',', '', $rateInput);
        if (!is_numeric($rate) || (float) $rate <= 0) {
            return back()->withInput()->withErrors(['frate' => 'Kurs LCP harus berupa angka lebih besar dari 0.']);
        }

        $tbolh = DB::table('tbolh')
            ->where('braco', $validated['braco'])
            ->where('formc', $validated['formc'])
            ->where('rinum', $validated['rinum'])
            ->where(function ($query) {
                $query->whereNull('sts02')->orWhereRaw("TRIM(sts02) <> 'D'");
            })
            ->first();

        if (!$tbolh) {
            return back()->withInput()->withErrors(['rinum' => 'RI tidak ditemukan atau sudah pernah diproses LCP.']);
        }

        $invoiceQuery = DB::table('tsupih_tbl')
            ->where('braco', $validated['braco'])
            ->where('formc', $validated['formc'])
            ->where('rinum', $validated['rinum']);

        if (!(clone $invoiceQuery)->exists()) {
            return back()->withInput()->withErrors(['rinum' => 'Tidak ada invoice untuk RI yang dipilih.']);
        }

        DB::transaction(function () use ($validated, $rate, $invoiceQuery) {
            DB::table('tbolh')
                ->where('braco', $validated['braco'])
                ->where('formc', $validated['formc'])
                ->where('rinum', $validated['rinum'])
                ->update([
                    'fkdate' => $validated['fkdate'],
                    'sts02' => 'D',
                    'updated_at' => now(),
                    'updated_by' => Auth::user()->name ?? null,
                ]);

            $invoiceQuery->update([
                'frate' => $rate,
                'sts01' => 'D',
                'updated_at' => now(),
                'updated_by' => Auth::user()->name ?? null,
            ]);
        });

        return redirect()->route('lcp_calculation.index')
            ->with('success', 'LCP untuk ' . $validated['formc'] . $validated['rinum'] . ' berhasil disimpan.');
    }

    public function update(Request $request, string $braco, string $formc, string $rinum)
    {
        $validated = $request->validate([
            'fkdate' => ['required', 'date'],
            'frate' => ['required', 'string', 'max:100'],
        ], [
            'fkdate.required' => 'Tanggal LCP harus diisi.',
            'frate.required' => 'Kurs LCP harus diisi.',
        ]);

        $rateInput = trim($validated['frate']);
        $rate = str_contains($rateInput, ',')
            ? str_replace(',', '.', str_replace('.', '', $rateInput))
            : str_replace(',', '', $rateInput);

        if (!is_numeric($rate) || (float) $rate <= 0) {
            return back()->withInput()->withErrors(['frate' => 'Kurs LCP harus berupa angka lebih besar dari 0.']);
        }

        $invoiceQuery = DB::table('tsupih_tbl')
            ->where('braco', $braco)
            ->where('formc', $formc)
            ->where('rinum', $rinum);

        if (!(clone $invoiceQuery)->exists()) {
            return redirect()->route('lcp_calculation.index')
                ->with('error', 'Invoice untuk ' . $formc . $rinum . ' tidak ditemukan.');
        }

        DB::transaction(function () use ($braco, $formc, $rinum, $validated, $rate, $invoiceQuery) {
            DB::table('tbolh')
                ->where('braco', $braco)
                ->where('formc', $formc)
                ->where('rinum', $rinum)
                ->update([
                    'fkdate' => $validated['fkdate'],
                    'updated_at' => now(),
                    'updated_by' => Auth::user()->name ?? null,
                ]);

            $invoiceQuery->update([
                'frate' => $rate,
                'updated_at' => now(),
                'updated_by' => Auth::user()->name ?? null,
            ]);
        });

        return redirect()->route('lcp_calculation.index')
            ->with('success', 'LCP untuk ' . $formc . ' ' . $rinum . ' berhasil diperbarui.');
    }
}
