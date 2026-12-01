<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

use App\Models\HsCode;
use Yajra\DataTables\DataTables;

class HsCodeController extends Controller
{
    public function index()
    {
        $hscode=DB::table('mhsno_tbl')->get();

        return view('master.hscode.hscode_index', compact('hscode'));
    }

    public function create(Request $request)
    {
        return view('master.hscode.hscode_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'hsn' => ['required', 'string', 'regex:/^[0-9.]+$/', 'unique:mhsno_tbl,hsn'],
            'descr'  => ['required', 'string'],
        ], [
            'hsn.required' => 'HS Code wajib diisi.',
            'hsn.regex'    => 'HS Code hanya boleh berisi angka dan titik.',
            'hsn.unique'   => 'HS Code sudah terdaftar.',
            'descr.required'  => 'Description wajib diisi.',
        ]);

        DB::beginTransaction();

        try {
            HsCode::create([
                'hsn'   => $request->hsn,
                'bm'    => $request->bm ?? '0',
                'bmt'   => $request->bmt ?? '0',
                'ppnbm' => $request->ppnbm ?? '0',
                'descr' => strtoupper(trim($request->descr)),
            ]);

            DB::commit();

            return redirect()->route('hscode.index')
                ->with('success', "Data HS Code \"{$request->hsn}\" berhasil disimpan.");

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Gagal simpan data hs code:', [
                'error' => $e->getMessage()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage());
        }
    }

    public function show(string $id)
    {
        $hscode = HsCode::findOrFail($id);

        return view('master.hscode.hscode_detail', compact('hscode'));
    }

    public function edit(string $id)
    {
        $hscode = HsCode::findOrFail($id);

        return view('master.hscode.hscode_edit', compact('hscode'));
    }

    public function update(Request $request, $hsn)
    {
        $hscode = HsCode::findOrFail($hsn);

        $request->validate([
            'hsn'   => ['required', 'string', 'regex:/^[0-9.]+$/', 'unique:mhsno_tbl,hsn,' . $hscode->hsn . ',hsn'],
            'descr' => ['required', 'string'],
        ], [
            'hsn.required'   => 'HS Code wajib diisi.',
            'hsn.regex'      => 'HS Code hanya boleh berisi angka dan titik.',
            'hsn.unique'     => 'HS Code sudah digunakan oleh data lain.',
            'descr.required' => 'Description wajib diisi.',
        ]);

        DB::beginTransaction();

        try {
            $hscode->update([
                'hsn'   => $request->hsn,
                'bm'    => $request->bm ?? '0',
                'bmt'   => $request->bmt ?? '0',
                'ppnbm' => $request->ppnbm ?? '0',
                'descr' => strtoupper(trim($request->descr)),
            ]);

            DB::commit();

            return redirect()->route('hscode.index')
                ->with('success', "Data HS Code \"{$request->hsn}\" berhasil diperbarui.");

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Gagal update data hs code:', [
                'error' => $e->getMessage()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $hscode = HsCode::findOrFail($id);

            $hsn = $hscode->hsn;

            $hscode->delete();

            DB::commit();

            return redirect()
                ->route('hscode.index')
                ->with('success', "HS Code \"$hsn\" berhasil dihapus.");

        } catch (\Exception $e) {

            DB::rollBack();

            \Log::error('Gagal hapus hs code:', [
                'error' => $e->getMessage()
            ]);

            return back()
                ->with('error', 'Terjadi kesalahan saat menghapus: ' . $e->getMessage());
        }
    }
}
