<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use App\Models\Mbranch;
use App\Models\Mvendor;

class ReportOutstandingPOController extends Controller
{
    public function create()
    {
        $braco = Auth::user()->cabang;
        $periode = DB::table('tperiode')
            ->where('braco', $braco)
            ->where('status', 'O')
            ->orderBy('periode', 'DESC')
            ->first();

        $bdate_s = null;
        $bdate_e = null;

        $supplier = Mvendor::orderBy('supna', 'ASC')->get();

        if ($periode) {
            $date = Carbon::createFromFormat('Ym', $periode->periode);
            $bdate_s = $date->copy()->startOfMonth()->format('Y-m-d');
            $bdate_e = $date->copy()->endOfMonth()->format('Y-m-d');
        }

        return view('purchasing.reports.list_po.list_po_create', compact('braco', 'supplier', 'bdate_s', 'bdate_e'));
    }

    private function queryOutstandingPO(Request $req)
    {
        $query = DB::table('pohdr_tbl as h')
            ->join('podtl_tbl as d', 'h.pono', '=', 'd.pono')
            ->leftJoin('mpromas as p', 'd.opron', '=', 'p.opron')
            ->leftJoin('mvendor_tbl as v', 'h.supno', '=', 'v.supno')
            ->select(
                'h.braco',
                'h.formc',
                'h.pono',
                'h.topay',
                'h.podat',
                'h.supno',
                'v.supna',
                'h.curco',
                'h.potype',
                'd.porli',
                'd.opron',
                'p.prona',
                'd.poqty',
                'd.rcqty',
                'd.stdqu',
                'd.berat',
                'd.price',
                'd.netpr',
                'd.odisa',
                'd.noted',
                'd.edeld'
            )
            ->whereBetween('h.podat', [$req->bdate_s, $req->bdate_e]);

        if (Auth::user()->cabang) {
            $query->where('h.braco', Auth::user()->cabang);
        }

        if ($req->po_status == 'Outstanding') {
            $query->whereRaw('d.poqty > d.rcqty');
        }

        if ($req->filled('supno')) {
            $query->where('h.supno', $req->supno);
        }

        if ($req->filled('po_formc')) {
            $typeMapping = [
                'PO' => 'Lokal',
                'PI' => 'Import',
                'PN' => 'Inventaris'
            ];

            $mappedType = $typeMapping[$req->po_formc] ?? $req->po_formc;
            $query->where('h.potype', $mappedType);
        }

        if ($req->sort_by == 'prona') {
            $query->orderBy('p.prona', 'ASC');
        } elseif ($req->sort_by == 'supplier') {
            $query->orderBy('v.supna', 'ASC')->orderBy('h.pono', 'ASC');
        } else {
            $query->orderBy('h.pono', 'ASC');
        }

        return $query->get()
            ->groupBy('pono')
            ->map(function ($rows) {
                return $rows->sortBy(function ($row) {
                    return is_numeric($row->porli) ? (float) $row->porli : PHP_FLOAT_MAX;
                })->values();
            });
    }

    public function previewOutstandingPO(Request $req)
    {
        $this->validateDateRange($req);
        $html = view('purchasing.reports.list_po.list_po_preview', $this->previewData($req))->render();

        $mpdf = new \Mpdf\Mpdf([
            'format'        => 'A4-L',
            'margin_top'     => 10,
            'margin_bottom'  => 10,
            'margin_left'    => 10,
            'margin_right'   => 10,
        ]);

        $mpdf->WriteHTML($html);
        $mpdf->Output('List_PO_Report.pdf', 'I');
    }

    public function exportExcel(Request $req)
    {
        $this->validateDateRange($req);
        $html = view('purchasing.reports.list_po.list_po_excel', [
            'items' => $this->queryOutstandingPO($req),
        ])->render();
        $filename = 'List_PO_' . now()->format('Ymd_His') . '.xls';

        return response("\xEF\xBB\xBF" . $html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function previewData(Request $req): array
    {
        $branch = Mbranch::where('braco', Auth::user()->cabang)->first();
        $vendor = $req->filled('supno') ? Mvendor::where('supno', $req->supno)->first() : null;

        return [
            'items' => $this->queryOutstandingPO($req),
            'start' => $req->bdate_s,
            'end' => $req->bdate_e,
            'po_status' => $req->po_status ?? 'Outstanding',
            'sort_by' => $req->sort_by ?? 'pono',
            'selectedSupplier' => $vendor ? $vendor->supno . ' - ' . $vendor->supna : null,
            'brana' => $branch->brana ?? Auth::user()->cabang,
        ];
    }

    private function validateDateRange(Request $request): void
    {
        $request->validate([
            'bdate_s' => ['required', 'date'],
            'bdate_e' => ['required', 'date', 'after_or_equal:bdate_s'],
        ], [
            'bdate_s.required' => 'Tanggal awal wajib dipilih.',
            'bdate_s.date' => 'Tanggal awal tidak valid.',
            'bdate_e.required' => 'Tanggal akhir wajib dipilih.',
            'bdate_e.date' => 'Tanggal akhir tidak valid.',
            'bdate_e.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $start = Carbon::parse($request->bdate_s)->startOfDay();
        $end = Carbon::parse($request->bdate_e)->startOfDay();
        if ($end->greaterThan($start->copy()->addMonthsNoOverflow(6))) {
            throw ValidationException::withMessages([
                'bdate_e' => 'Rentang tanggal List PO maksimal 6 bulan.',
            ]);
        }
    }
}
