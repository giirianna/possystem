@extends('layouts.app')

@section('title', 'Daftar Kas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Kas</h5>
                    <a href="{{ route('cashes.create') }}" class="btn btn-primary btn-sm">+ Tambah Kas</a>
                </div>
                <div class="card-body">
                    @if($cashes->count())
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Kas</th>
                                        <th>Jumlah</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cashes as $cash)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $cash->name }}</td>
                                            <td>Rp {{ number_format($cash->amount, 0, ',', '.') }}</td>
                                            <td>
                                                <a href="{{ route('cashes.edit', $cash->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('cashes.destroy', $cash->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus kas ini?')">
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
                        <div class="alert alert-info">Belum ada data kas.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection