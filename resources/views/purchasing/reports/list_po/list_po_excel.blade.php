<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body>
    <table border="1" cellspacing="0" cellpadding="4" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th style="border: 1px solid #000; font-weight: bold;">Cab</th>
                <th style="border: 1px solid #000; font-weight: bold;">FC</th>
                <th style="border: 1px solid #000; font-weight: bold;">PO</th>
                <th style="border: 1px solid #000; font-weight: bold;">TOP</th>
                <th style="border: 1px solid #000; font-weight: bold;">Tanggal</th>
                <th style="border: 1px solid #000; font-weight: bold;">Supplier</th>
                <th style="border: 1px solid #000; font-weight: bold;">Line</th>
                <th style="border: 1px solid #000; font-weight: bold;">Kode</th>
                <th style="border: 1px solid #000; font-weight: bold;">Nama Barang</th>
                <th style="border: 1px solid #000; font-weight: bold;">Qty</th>
                <th style="border: 1px solid #000; font-weight: bold;">Satuan</th>
                <th style="border: 1px solid #000; font-weight: bold;">Berat</th>
                <th style="border: 1px solid #000; font-weight: bold;">Harga Satuan</th>
                <th style="border: 1px solid #000; font-weight: bold;">Total Gross</th>
                <th style="border: 1px solid #000; font-weight: bold;">Total Disc</th>
                <th style="border: 1px solid #000; font-weight: bold;">Total</th>
                <th style="border: 1px solid #000; font-weight: bold;">MU</th>
                <th style="border: 1px solid #000; font-weight: bold;">Noted</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $rows)
                @foreach($rows as $item)
                    @php
                        $berat = (float) $item->berat;
                        $totalGross = (float) $item->price * ($berat != 0 ? $berat : 1) * (float) $item->poqty;
                        $total = $totalGross - (float) $item->odisa;
                    @endphp
                    <tr>
                        <td style="border: 1px solid #000;">{{ $item->braco }}</td>
                        <td style="border: 1px solid #000;">{{ $item->formc }}</td>
                        <td style="border: 1px solid #000;">{{ $item->pono }}</td>
                        <td style="border: 1px solid #000;">{{ $item->topay }}</td>
                        <td style="border: 1px solid #000;">{{ $item->podat }}</td>
                        <td style="border: 1px solid #000;">{{ $item->supna }}</td>
                        <td style="border: 1px solid #000;">{{ $item->porli }}</td>
                        <td style="border: 1px solid #000;">{{ $item->opron }}</td>
                        <td style="border: 1px solid #000;">{{ $item->prona }}</td>
                        <td style="border: 1px solid #000;">{{ $item->poqty }}</td>
                        <td style="border: 1px solid #000;">{{ $item->stdqu }}</td>
                        <td style="border: 1px solid #000;">{{ $item->berat }}</td>
                        <td style="border: 1px solid #000;">{{ $item->price }}</td>
                        <td style="border: 1px solid #000;">{{ $totalGross }}</td>
                        <td style="border: 1px solid #000;">{{ $item->odisa }}</td>
                        <td style="border: 1px solid #000;">{{ $total }}</td>
                        <td style="border: 1px solid #000;">{{ $item->curco }}</td>
                        <td style="border: 1px solid #000;">{{ $item->noted }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</body>
</html>
