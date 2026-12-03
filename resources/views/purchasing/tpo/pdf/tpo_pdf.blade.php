<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Purchase Order {{$tpohdr->pono}}</title>
<style>
    body {
        font-family: sans-serif; 
        font-size: 8pt;
        margin-bottom: 0;
    }

    table {
        width: 100%; 
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #000; 
        padding: 5px; 
        font-size: inherit;
    }

    tr {
        page-break-inside: avoid;
    }

    .no-border td, .no-border th {
        border: none !important;
    }

    .right { 
        text-align: right;
    }

    .center {
        text-align: center;
    }

    .content {
        flex: 1;
    }

    /* Bagian total + tanda tangan */
    .footer-summary {
        margin-top: 20px;
        page-break-inside: avoid;
        break-inside: avoid;
    }

    .footer-summary table { 
        width: 100%;
        border: none;
    }

    .footer-summary td {
        border: none;
        padding: 5px;
        font-size: 10pt;
    }
</style>
</head>
<body>

<div class="content">
    <!-- Header Perusahaan -->
    <table class="no-border">
        <tr>
            <td style="width:70%">
                <img width="20%" src="{{ URL::asset('img/logomugi.png'); }}" alt="logo"><br>
                Jl.M.T.HARYONO KAV.10, TEBET, TEBET BARAT, TEBET, KOTA ADM.JAKARTA SELATAN, DKI JAKARTA, 12810<br>
                Phone : (62)21-8308415  Fax : (62)21-8308422 <br>
                NPWP : 0013 0857 0906 2000 
            </td>
        </tr>
        <br>
        <br>
        <tr>
            <td class="center" style="width:30%">
                <h1>PURCHASE ORDER</h1>
            </td>
        </tr>
    </table>
    
    <!-- Info Supplier & Penerima -->
    <table class="no-border" style="margin-top:10px;">
        <tr>
            <td class="left" style="width:33%; vertical-align:top">
                <b>SUPPLIER :</b><br>
                {{ $tpohdr->supno }} - {{ $tpohdr->vendor->supna ?? '' }}<br>
                {{ $tpohdr->vendor->address ?? '' }}<br>
                {{ $tpohdr->vendor->city ?? '' }}<br>
                @if ($tpohdr->vendor->phone != null)
                    Tel: {{ $tpohdr->vendor->phone ?? '' }}<br>
                @endif
                @if ($tpohdr->vendor->fax != null)
                    Fax: {{ $tpohdr->vendor->fax ?? '' }}<br>
                @endif
                @if ($tpohdr->vendor->contact != null)
                    Attn: {{ $tpohdr->vendor->contact ?? '' }}<br>
                @endif
            </td>
            <td class="left" style="width:33%; vertical-align:top">
                <b>DIKIRIM KE :</b><br>
                {{ $tpohdr->branches->conam }}<br>
                {{ $tpohdr->branches->address }}<br>
                ATTN: {{ $tpohdr->branches->contactp }}
            </td>
            <td style="width:5%"></td>
            <td class="left" style="width:13%; vertical-align:top">
                <b>NOMOR PO</b><br>
                <b>TANGGAL PO</b> 
            </td>
            <td class="left" style="width:1%; vertical-align:top">
                <b>:</b>
                <br>
                <b>:</b> 
                <br>
            </td>
            <td class="left" style="width:13%; vertical-align:top">
                {{ $tpohdr->pono }}<br>
                {{ \Carbon\Carbon::parse($tpohdr->podat)->format('d-m-Y') }}<br>
            </td>
        </tr>
    </table>
    
    <!-- Info Nomor PO -->
    <table class="no-border" style="margin-top:10px;">
        <tr>
            <td class="left" style="width:50%">TOP: {{ $tpohdr->topay }} {{ $tpohdr->tdesc }}</td>
            <td class="right" style="width:50%">Currency: {{ $tpohdr->curco }}</td>
        </tr>
    </table>
    
    <!-- Detail Barang -->
    <table style="margin-top:15px; overflow: wrap; flex:1">
        <thead>
            <tr>
                <th style="width: 9%">Quantity</th>
                <th style="width: 42%">Nama Barang</th>
                <th style="width: 10%">Berat/Vol</th>
                <th style="width: 12%">Harga Satuan</th>
                <th style="width: 11%">Diskon</th>
                <th style="width: 15%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @php $totalpph = 0; @endphp
            @foreach($tpohdr->tpodtl as $i => $d)
                @php
                    $jumlah = $d->netpr;
                    $pph = round($jumlah * (($d->pphd ?? 0) / 100), 2);
                    $totalpph += $pph;
                @endphp
                <tr>
                    <td class="center">{{ $d->poqty }} {{ $d->mpromas->stdqu }}</td>
                    <td>
                        {{ $d->mpromas->prona ?? '-' }}
                        @if(!empty($d->noted))
                        <table class="no-border" style="margin-left: 5px; overflow: wrap;">
                            <tr><td>{{ $d->noted }}</td></tr>
                        </table>
                        @endif
                    </td>
                    <td class="center">{{ $d->berat ?? '-' }}</td>
                    <td class="right">{{ formatNumberOnly($d->price, $tpohdr->curco) }}</td>
                    <td class="right">{{ formatNumberOnly($d->odisa ?? 0, $tpohdr->curco) }}</td>
                    <td class="right">{{ formatNumberOnly($jumlah, $tpohdr->curco) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Ringkasan Total & Tanda Tangan (tanpa outline) -->
    <div class="footer-summary">
        <div style="border-top:1px dashed #00000049; margin-bottom:10px; padding-top: 5px;"></div>
        <table class="no-border" style="margin-top:10px;">
            <tr>
                @php
                    $subtotal   = $tpohdr->gramt;
                    $diskon     = $tpohdr->diamt ?? 0;
                    $netamount  = round($subtotal - $diskon, 2);
                    $ppn        = round($netamount * ($tpohdr->vatax / 100), 2);
                    $grandtotal = round($netamount + $ppn + $totalpph, 2);
                @endphp
    
                <td style="width:60%; vertical-align:top">
                    <b>Note :</b><br>
                    {{ $tpohdr->noteh }}<br><br>
                    <b>TERBILANG :</b> <br>
                    # {{ strtoupper(terbilang($grandtotal)) }} RUPIAH #
                </td>
                <td style="width:40%">
                    <table class="no-border">
                        <tr>
                            <td>Sub Total</td>
                            <td class="right">{{ formatNumberOnly($subtotal, $tpohdr->curco) }}</td>
                        </tr>
                        <tr>
                            <td>Discount</td>
                            <td class="right">{{ $diskon != 0 ? '- ' . formatNumberOnly($diskon, $tpohdr->curco) : '0' }}</td>
                        </tr>
                        <tr>
                            <td>Net Amount</td>
                            <td class="right">{{ formatNumberOnly($netamount, $tpohdr->curco) ?? '0' }}</td>
                        </tr>
                        <tr>
                            <td>PPN @if($tpohdr->vatax != 0){{ $tpohdr->vatax }}%@endif</td>
                            <td class="right">{{ $ppn != 0 ? '' . formatNumberOnly($ppn, $tpohdr->curco) : '0' }}</td>
                        </tr>
                        @php
                            $uniquePph = $tpohdr->tpodtl->pluck('pphd')->map(fn($v) => (float) $v)->unique();
                            $pphLabel  = ($uniquePph->count() === 1 && $uniquePph->first() != 0) ? $uniquePph->first() . '%' : '';
                        @endphp

                        <tr>
                            <td>PPH {{ $pphLabel }}</td>
                            <td class="right">{{ $totalpph != 0 ? formatNumberOnly($totalpph, $tpohdr->curco) : '0' }}</td>
                        </tr>
                        <tr>
                            <td><b>Grand Total</b></td>
                            <td class="right"><b>{{ formatNumberOnly($grandtotal, $tpohdr->curco) }}</b></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    
        <table class="no-border" style="width:100%; margin-top:40px;">
            <tr>
                @if (!empty($tpohdr->formcode?->pos1) || !empty($tpohdr->formcode?->name1))
                    <td class="center">{{ $tpohdr->formcode?->pos1 ?? '' }}</td>
                @endif
    
                @if(!empty($tpohdr->formcode?->pos2) || !empty($tpohdr->formcode?->name2))
                    <td class="center">{{ $tpohdr->formcode->pos2 }}</td>
                @endif
    
                @if(!empty($tpohdr->formcode?->pos3) || !empty($tpohdr->formcode?->name3))
                    <td class="center">{{ $tpohdr->formcode->pos3 }}</td>
                @endif
    
                @if(!empty($tpohdr->formcode?->pos4) || !empty($tpohdr->formcode?->name4))
                    <td class="center">{{ $tpohdr->formcode->pos4 }}</td>
                @endif
            </tr>
    
            <tr style="height:80px;">
                <td class="center" style="padding-top: 40px">&nbsp;</td>
                @if(!empty($tpohdr->formcode?->pos1) || !empty($tpohdr->formcode?->name1)) <td class="center"></td> @endif
                @if(!empty($tpohdr->formcode?->pos2) || !empty($tpohdr->formcode?->name2)) <td class="center"></td> @endif
                @if(!empty($tpohdr->formcode?->pos3) || !empty($tpohdr->formcode?->name3)) <td class="center"></td> @endif
                @if(!empty($tpohdr->formcode?->pos4) || !empty($tpohdr->formcode?->name4)) <td class="center"></td> @endif
            </tr>
    
            <tr>
                @if(!empty($tpohdr->formcode?->pos1))
                    <td class="center">( {{ trim($tpohdr->formcode?->name1 ?? '') !== '' ? $tpohdr->formcode->name1 : '....................' }} )</td>
                @endif
    
                @if(!empty($tpohdr->formcode?->pos2))
                    <td class="center">( {{ trim($tpohdr->formcode?->name2 ?? '') !== '' ? $tpohdr->formcode->name2 : '....................' }} )</td>
                @endif
    
                @if(!empty($tpohdr->formcode?->pos3))
                    <td class="center">( {{ trim($tpohdr->formcode?->name3 ?? '') !== '' ? $tpohdr->formcode->name3 : '....................' }} )</td>
                @endif
    
                @if(!empty($tpohdr->formcode?->pos4))
                    <td class="center">( {{ trim($tpohdr->formcode?->name4 ?? '') !== '' ? $tpohdr->formcode->name4 : '....................' }} )</td>
                @endif
            </tr>
        </table>
    </div>
    
    <htmlpagefooter name="myFooter">
        <hr>
    
        <div style="font-size: 10px">{{ date('d-m-Y H:i:s') }}</div>
        <div style="font-size: 10px">{{ $tpohdr->formcode?->docd1 ?? '' }}</div>
        <div style="font-size: 10px">{{ $tpohdr->formcode?->docd2 ?? '' }}</div>
        <div style="text-align: right; font-size: 9pt;">
            {PAGENO}/{nbpg}
        </div>
    </htmlpagefooter>
</div>
</body>
</html>
