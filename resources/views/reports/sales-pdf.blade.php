<h2 style="text-align:center">LAPORAN PENJUALAN</h2>
<table style="width:100%; border-collapse: collapse; margin-top:20px;">
    <thead>
        <tr>
            <th style="border:1px solid #000; padding:6px;">No</th>
            <th style="border:1px solid #000; padding:6px;">No Invoice</th>
            <th style="border:1px solid #000; padding:6px;">Tanggal</th>
            <th style="border:1px solid #000; padding:6px;">Pelanggan</th>
            <th style="border:1px solid #000; padding:6px;">Kas</th>
            <th style="border:1px solid #000; padding:6px;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sales as $sale)
        <tr>
            <td style="border:1px solid #000; padding:6px;">{{ $loop->iteration }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $sale->order_number }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $sale->order_date?->format('d-m-Y') }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $sale->customer?->name ?? 'Umum' }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $sale->cash->name }}</td>
            <td style="border:1px solid #000; padding:6px;">Rp {{ number_format($sale->total_cost, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>