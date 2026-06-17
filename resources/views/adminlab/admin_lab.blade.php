@extends('layouts.admin') 

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Dashboard Admin Laboratorium</h1>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Menunggu Persetujuan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $countPending ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Sedang Dipinjam</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $countActive ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Permintaan Peminjaman Terbaru</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr>
                        <td>{{ $b->user->name ?? 'User' }}</td>
                        <td>{{ $b->tool->name ?? 'Alat' }}</td>
                        <td><span class="badge bg-warning">{{ $b->status }}</span></td>
                        <td>
                            <form action="{{ route('adminlab.updateStatus', $b->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button name="status" value="Dipinjam" class="btn btn-sm btn-success">Setujui</button>
                                <button name="status" value="Ditolak" class="btn btn-sm btn-danger">Tolak</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4">Tidak ada peminjaman baru.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection