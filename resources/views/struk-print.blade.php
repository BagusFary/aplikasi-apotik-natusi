<!DOCTYPE html>
<html>
<head>
    <title>Struk #{{ $transaksi->no_struk }}</title>
    <style>
        body { font-family: monospace; font-size: 12px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border-bottom: 1px dashed #000; padding: 5px; }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <h3>APOTEK SEHAT SELALU</h3>
        <hr>
    </div>
    
    <p>No: {{ $transaksi->no_struk }}<br>
    Tgl: {{ $transaksi->tanggal_transaksi }}</p>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->details as $detail)
            <tr>
                <td>{{ $detail->obat->nama_obat }}</td>
                <td class="text-center">{{ $detail->qty }}</td>
                <td class="text-right">Rp {{ number_format($detail->subtotal) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-right" style="margin-top: 10px;">
        <h3>Total: Rp {{ number_format($transaksi->total_bayar) }}</h3>
    </div>
</body>
</html>