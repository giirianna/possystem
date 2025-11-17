@extends('layouts.app')
@section('title', 'Log Histories')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Log Histories</h5>
            <span class="badge bg-info">Audit Trail - Read Only</span>
        </div>
        <div class="card-body">
            @if($logs->isEmpty())
                <p class="text-center text-muted">Belum ada log aktivitas.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tabel</th>
                                <th>Aksi</th>
                                <th>User</th>
                                <th>Waktu</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                            <tr>
                                <td>{{ $logs->firstItem() + $loop->index }}</td>
                                <td><code>{{ $log->table_name }}</code></td>
                                <td>
                                    @if($log->action == 'created')
                                        <span class="badge bg-success">Dibuat</span>
                                    @elseif($log->action == 'updated')
                                        <span class="badge bg-warning">Diubah</span>
                                    @else
                                        <span class="badge bg-danger">Dihapus</span>
                                    @endif
                                </td>
                                <td>{{ $log->user }}</td>
                                <td>{{ $log->timestamp?->format('d-m-Y H:i:s') }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#logModal{{ $log->id }}">
                                        Lihat
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal Detail -->
                            <div class="modal fade" id="logModal{{ $log->id }}" tabindex="-1" aria-labelledby="logModalLabel{{ $log->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="logModalLabel{{ $log->id }}">Detail Log #{{ $log->id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <strong>Tabel:</strong> {{ $log->table_name }}
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Aksi:</strong> 
                                                    @if($log->action == 'created')
                                                        <span class="badge bg-success">{{ $log->action }}</span>
                                                    @elseif($log->action == 'updated')
                                                        <span class="badge bg-warning">{{ $log->action }}</span>
                                                    @else
                                                        <span class="badge bg-danger">{{ $log->action }}</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <strong>User:</strong> {{ $log->user }}
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Waktu:</strong> {{ $log->timestamp?->format('d-m-Y H:i:s') }}
                                                </div>
                                            </div>

                                            @if($log->old_data || $log->new_data)
                                            <hr>
                                            <ul class="nav nav-tabs" id="logTabs{{ $log->id }}" role="tablist">
                                                @if($log->old_data)
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="oldDataTab{{ $log->id }}" data-bs-toggle="tab" data-bs-target="#oldData{{ $log->id }}" type="button">Data Lama</button>
                                                </li>
                                                @endif

                                                @if($log->new_data)
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link {{ !$log->old_data ? 'active' : '' }}" id="newDataTab{{ $log->id }}" data-bs-toggle="tab" data-bs-target="#newData{{ $log->id }}" type="button">Data Baru</button>
                                                </li>
                                                @endif
                                            </ul>

                                            <div class="tab-content mt-3" id="logTabsContent{{ $log->id }}">
                                                @if($log->old_data)
                                                <div class="tab-pane fade show active" id="oldData{{ $log->id }}" role="tabpanel">
                                                    <div class="bg-light p-3 rounded">
                                                        <div class="row">
                                                            @foreach($log->old_data as $key => $value)
                                                            <div class="col-md-6 mb-2">
                                                                <strong>{{ ucfirst($key) }}:</strong> {{ $value }}
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif

                                                @if($log->new_data)
                                                <div class="tab-pane fade {{ !$log->old_data ? 'show active' : '' }}" id="newData{{ $log->id }}" role="tabpanel">
                                                    <div class="bg-light p-3 rounded">
                                                        <div class="row">
                                                            @foreach($log->new_data as $key => $value)
                                                            <div class="col-md-6 mb-2">
                                                                <strong>{{ ucfirst($key) }}:</strong> {{ $value }}
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $logs->links() }}
            @endif
        </div>
    </div>
</div>
@endsection