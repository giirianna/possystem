@extends('layouts.app')

@section('title', 'Log Aktivitas Pengguna')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Log Aktivitas (Audit Trail)</h5>
                    <button class="btn btn-outline-secondary btn-sm">Ekspor CSV</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Pengguna</th>
                                    <th>Aksi</th>
                                    <th>Tabel</th>
                                    <th>Entitas ID</th>
                                    <th>Perubahan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>15 Mei 2025, 14:30</td>
                                    <td>admin</td>
                                    <td><span class="badge bg-success">Create</span></td>
                                    <td>Products</td>
                                    <td>#1024</td>
                                    <td>Buku Tulis A5 ditambahkan</td>
                                </tr>
                                <tr>
                                    <td>15 Mei 2025, 13:15</td>
                                    <td>kasir1</td>
                                    <td><span class="badge bg-info">Update</span></td>
                                    <td>Orders</td>
                                    <td>#INV-001</td>
                                    <td>Status diubah ke "Selesai"</td>
                                </tr>
                                <tr>
                                    <td>14 Mei 2025, 10:22</td>
                                    <td>admin</td>
                                    <td><span class="badge bg-danger">Delete</span></td>
                                    <td>Customers</td>
                                    <td>#55</td>
                                    <td>Data pelanggan dihapus</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection