@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Stock Opname</h2>
        <a href="{{ route('stock-opname.create') }}" class="btn btn-primary btn-sm">Tambah Opname</a>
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
                        <th>Nomor Opname</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($opnames as $opname)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $opname->opname_number }}</td>
                        <td>{{ $opname->opname_date->format('d-m-Y') }}</td>
                        <td>{{ Str::limit($opname->description, 30) }}</td>
                        <td>
                            <a href="{{ route('stock-opname.show', $opname) }}" class="btn btn-sm btn-info">Detail</a>
                            <form action="{{ route('stock-opname.destroy', $opname) }}" method="POST" style="display:inline">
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