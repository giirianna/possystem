<h2 style="text-align:center">LAPORAN LABA RUGI</h2>
<table style="width:100%; border-collapse: collapse; margin-top:20px;">
    <thead>
        <tr>
            <th style="border:1px solid #000; padding:6px;">No</th>
            <th style="border:1px solid #000; padding:6px;">Tanggal</th>
            <th style="border:1px solid #000; padding:6px;">Kategori</th>
            <th style="border:1px solid #000; padding:6px;">Kas</th>
            <th style="border:1px solid #000; padding:6px;">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach($records as $record)
        <tr>
            <td style="border:1px solid #000; padding:6px;">{{ $loop->iteration }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $record->date?->format('d-m-Y') }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $record->category }}</td>
            <td style="border:1px solid #000; padding:6px;">{{ $record->cash->name }}</td>
            <td style="border:1px solid #000; padding:6px;">Rp {{ number_format($record->amount, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>