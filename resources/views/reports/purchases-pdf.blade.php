<h2 style="text-align:center">LAPORAN PEMBELIAN</h2>
<table style="width:100%; border-collapse: collapse; margin-top:20px;">
    <thead>
        <tr>
            <th style="border:1px solid #000; padding:6px;">No</th>
            <th style="border:1px solid #000; padding:6px;">No Faktur</th>
            <th style="border:1px solid #000; padding:6px;">Tanggal</th>
            <th style="border:1px solid #000; padding:6px;">Pemasok</th>
            <th style="border:1px solid #000; padding:6px;">Kas</th>
            <th style="border:1px solid #000; padding:6px;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($purchases as $purchase)
        <tr>
            <td style="border:1px solid #000; padding:6px;">{{ $loop->iteration }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $purchase->purchase_number }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $purchase->purchase_date?->format('d-m-Y') }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $purchase->supplier->name }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $purchase->cash->name }}</td>
            <td style="border:1px solid #000; padding:6px;">Rp {{ number_format($purchase->total_cost, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>