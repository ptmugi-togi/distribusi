<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Purchase Order {{$tpohdr->pono}}</title>
    <style>
        body {
            font-family: sans-serif; 
            font-size: 8pt;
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

        .no-border td, .no-border th {
            border: none !important;
        }

        .right { 
            text-align: right;
        }

        .center {
            text-align: center;
        }

        /* Bagian total + tanda tangan */
        .footer-summary {
            position: relative;
            bottom: 0;
            left: 0;
            right: 0;
            margin-top: 20px;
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
        <tr valign="top">
            <td class="left" style="width:33%; vertical-align:top">
                <b>VENDOR :</b><br>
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
                <b>DELIVERY TO :</b><br>
                {{ $tpohdr->branches->conam }}<br>
                {{ $tpohdr->branches->address }}<br>
                ATTN. {{ $tpohdr->branches->contactp }}
            </td>
            <td style="width:8%"></td>
            <td class="left" style="width:10%; vertical-align:top">
                <b>PO NO.</b><br>
                <b>PO DATE</b> 
            </td>
            <td class="left" style="width:1px; vertical-align:top">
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
            <td class="left" style="width:40%">TOP: {{ $tpohdr->topay }} {{ $tpohdr->tdesc }}</td>
            <td class="left" style="width:45%">EXP. DELIVERY: {{ date('d-m-Y', strtotime($tpohdr->tpodtl->first()->edeld)) }}</td>
            <td class="right" style="width:15%">CURRENCY: {{ $tpohdr->curco }}</td>
        </tr>
    </table>

    <!-- Detail Barang -->
    <table style="margin-top:15px; overflow: wrap;">
        <thead>
            <tr>
                <th style="width: 63%">Product Description</th>
                <th style="width: 9%">Quantity</th>
                <th style="width: 12%">Unit Price</th>
                <th style="width: 15%">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tpohdr->tpodtl as $i => $d)
                @php
                    $weightFactor = (float) ($d->berat ?? 0) > 0 ? (float) $d->berat : 1;
                    $lineGross = (float) $d->price * $weightFactor * (float) $d->poqty;
                    $diskonDetail = (float) ($d->odisa ?? 0);
                    if ($diskonDetail <= 0 && (float) ($d->odisp ?? 0) > 0) {
                        $diskonDetail = round($lineGross * ((float) $d->odisp / 100), 2);
                    }
                    $jumlah = round(max(0, $lineGross - $diskonDetail), 2);
                @endphp
                <tr>
                    <td>
                        {{ $d->mpromas->prona ?? '-' }}
                        @if(!empty($d->noted))
                        <table class="no-border" style="margin-left: 5px; overflow: wrap;">
                            <tr><td>{{ $d->noted }}</td></tr>
                        </table>
                        @endif
                    </td>
                    <td class="center">{{ $d->poqty }} {{ $d->mpromas->stdqu }}</td>
                    <td class="right">{{ formatNumberOnly($d->price, $tpohdr->curco) }}</td>
                    <td class="right">{{ formatNumberOnly($jumlah, $tpohdr->curco) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <htmlpagefooter name="myFooter">
        <!-- Ringkasan Total & Tanda Tangan (tanpa outline) -->
        <div class="footer-summary">
            <div style="border-top:1px dashed #00000049; margin-bottom:10px;"></div>
            <table class="no-border" style="margin-top:10px;">
                <tr>
                    {{-- itungan harga --}}
                    @php
                        $diskonHdr  = $tpohdr->diamt ?? 0;
                        $netExw     = $tpohdr->gramt ?? 0;
                        $totalExw   = round($netExw + $diskonHdr, 2);
                        $grandtotal = round($netExw + ($tpohdr->freight_cost ?? 0), 2);
                    @endphp

                    <td style="width:60%; vertical-align:top">
                        <b>Note :</b><br>
                        {{ $tpohdr->noteh }}
                    </td>
                    <td style="width:40%">
                        <table class="no-border">
                            <tr>
                                <td>Total EXW</td>
                                <td class="right">{{ formatNumberOnly($totalExw, $tpohdr->curco) }}</td>
                            </tr>
                            @if($diskonHdr > 0)
                            <tr>
                                <td>Discount</td>
                                <td class="right">- {{ formatNumberOnly($diskonHdr, $tpohdr->curco) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td>Freight Cost</td>
                                <td class="right">{{ $tpohdr->freight_cost != 0 ? formatNumberOnly($tpohdr->freight_cost, $tpohdr->curco) : '0' }}</td>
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
                    @if(!empty($tpohdr->formcode?->pos1) || !empty($tpohdr->formcode?->name1))
                        <td class="center">( {{ $tpohdr->formcode?->name1 ?? '....................' }} )</td>
                    @endif

                    @if(!empty($tpohdr->formcode?->pos2) || !empty($tpohdr->formcode?->name2))
                        <td class="center">( {{ $tpohdr->formcode->name2 }} )</td>
                    @endif

                    @if(!empty($tpohdr->formcode?->pos3) || !empty($tpohdr->formcode?->name3))
                        <td class="center">( {{ $tpohdr->formcode->name3 }} )</td>
                    @endif

                    @if(!empty($tpohdr->formcode?->pos4) || !empty($tpohdr->formcode?->name4))
                        <td class="center">( {{ $tpohdr->formcode->name4 }} )</td>
                    @endif
                </tr>
            </table>

            <hr>

            <div style="font-size: 10px">{{ date('d-m-Y H:i:s') }}</div>
            <div style="font-size: 10px">{{ $tpohdr->formcode?->docd1 ?? '' }}</div>
            <div style="font-size: 10px">{{ $tpohdr->formcode?->docd2 ?? '' }}</div>
            <div style="text-align: right; font-size: 9pt;">
                {PAGENO}/{nbpg}
            </div>
        </div>
    </htmlpagefooter>

</body>
</html>
