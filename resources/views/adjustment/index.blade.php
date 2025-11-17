@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Penyesuaian Stok (Adjustment)</h2>
        <a href="{{ route('adjustment.create') }}" class="btn btn-primary btn-sm">Tambah Adjustment</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adjustments as $adj)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $adj->adjustment_number }}</td>
                        <td>{{ $adj->adjustment_date->format('d-m-Y') }}</td>
                        <td>{{ Str::limit($adj->description, 30) }}</td>
                        <td>
                            <a href="{{ route('adjustment.show', $adj) }}" class="btn btn-sm btn-info">Detail</a>
                            <form action="{{ route('adjustment.destroy', $adj) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection