@extends('layouts.app')

@section('title', 'Daftar Transaksi Keuangan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Transaksi Keuangan</h5>
                    <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">+ Tambah Transaksi</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($transactions->count())
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Kategori</th>
                                        <th>Kas</th>
                                        <th>Nama</th>
                                        <th>Catatan</th>
                                        <th>Jumlah</th>
                                        <th>Tipe</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $transaction)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}</td>
                                            <td>{{ $transaction->category->name }}</td>
                                            <td>{{ $transaction->cash->name }}</td>
                                            <td>{{ $transaction->name }}</td>
                                            <td>
                                                @if($transaction->description)
                                                    {{ Str::limit($transaction->description, 40, '...') }}
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>
                                                @if($transaction->category->parent_type == 'in')
                                                    <span class="text-success">+ Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
                                                @else
                                                    <span class="text-danger">- Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $transaction->category->parent_type == 'in' ? 'success' : 'danger' }}">
                                                    {{ $transaction->category->parent_type == 'in' ? 'Kas Masuk' : 'Kas Keluar' }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('transactions.edit', $transaction->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus transaksi ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">Belum ada transaksi keuangan.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection