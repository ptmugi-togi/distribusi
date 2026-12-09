<?php

namespace App\Http\Controllers;

use App\Models\Mvendor;
use App\Models\Mcurco;
use App\Models\Mbranch;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    public function index()
    {
        return view('master.vendor.vendor_index');
    }

    public function data()
    {
        $vendors = Mvendor::query()->select([
            'supno',
            'supna',
            'address',
            'topay',
            'formc',
        ]);

        return datatables()
            ->of($vendors)
            ->addColumn('action', function ($vendor) {
                return view('master.vendor.vendor_action', compact('vendor'))->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('master.vendor.vendor_create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['supno'] = mb_strtoupper(trim($data['supno']), 'UTF-8');

        Mvendor::create($data);

        return redirect()->route('vendor.index')
            ->with('success', 'Data vendor "' . $data['supno'] . ' - ' . $data['supna'] . '" berhasil disimpan.');
    }

    public function show(string $supno)
    {
        $vendor = Mvendor::findOrFail($supno);

        return view('master.vendor.vendor_detail', compact('vendor'));
    }

    public function edit(string $supno)
    {
        $vendor = Mvendor::findOrFail($supno);

        return view('master.vendor.vendor_edit', array_merge(
            compact('vendor'),
            $this->formOptions()
        ));
    }

    public function update(Request $request, string $supno)
    {
        $vendor = Mvendor::findOrFail($supno);
        $data = $this->validatedData($request, $vendor->supno);
        $vendor->fill($data)->save();

        return redirect()->route('vendor.index')
            ->with('success', 'Data vendor "' . $vendor->supno . ' - ' . $vendor->supna . '" berhasil diubah.');
    }

    public function destroy(string $supno)
    {
        $vendor = Mvendor::findOrFail($supno);

        try {
            $vendor->delete();
        } catch (QueryException $exception) {
            return redirect()->route('vendor.index')
                ->with('error', 'Vendor tidak dapat dihapus karena masih digunakan pada transaksi.');
        }

        return redirect()->route('vendor.index')
            ->with('success', 'Data vendor "' . $vendor->supno . ' - ' . $vendor->supna . '" berhasil dihapus.');
    }

    private function validatedData(Request $request, ?string $currentSupno = null): array
    {
        $uppercaseFields = ['supno', 'address', 'contact', 'city', 'alpse'];
        $uppercaseValues = [];
        foreach ($uppercaseFields as $field) {
            $value = $request->input($field);
            if (is_string($value)) {
                $uppercaseValues[$field] = mb_strtoupper($value, 'UTF-8');
            }
        }
        $request->merge($uppercaseValues);

        $supnoRule = Rule::unique('mvendor_tbl', 'supno');
        if ($currentSupno !== null) {
            $supnoRule->ignore($currentSupno, 'supno');
        }

        $data = $request->validate([
            'supno' => ['required', 'string', 'max:8', $supnoRule],
            'formc' => 'nullable|string|max:2',
            'title' => 'nullable|string|max:10',
            'prpos' => 'required|string|size:1',
            'supna' => 'required|string|max:200',
            'vgrp' => 'required|in:I,L',
            'taxrn' => 'nullable|string|max:50',
            'taxas' => 'nullable|in:Y,N',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:50',
            'phone' => 'required|string|max:50',
            'fax' => 'nullable|string|max:50',
            'post' => 'nullable|string|max:15',
            'contact' => 'required|string|max:40',
            'topay' => 'required|integer|min:0',
            'dopen' => 'required|date',
            'alpse' => 'nullable|string|max:20',
            'curco' => 'nullable|string|size:3',
            'braco' => 'required|string|size:3',
            'email' => 'nullable|email|max:50',
        ]);

        $data['formc'] = $data['formc'] ?? '';
        $data['curco'] = $data['curco'] ?? '';

        return $data;
    }

    private function formOptions(): array
    {
        return [
            'currencies' => Mcurco::query()->orderBy('curco')->get(['curco', 'desc_curco']),
            'branches' => Mbranch::query()->orderBy('braco')->get(['braco', 'brana']),
        ];
    }
}
