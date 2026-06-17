@extends('layouts.admin') {{-- Sesuaikan dengan nama file layout admin Anda --}}

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Dashboard Admin Laboratorium</h1>

    <div class="row">
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Menunggu Persetujuan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $countPending }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Sedang Dipinjam</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $countActive }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Permintaan Peminjaman Terbaru</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $b)
                        <tr>
                            <td>{{ $b->nama_mahasiswa }} ({{ $b->nim }})</td>
                            <td>{{ $b->nama_alat }}</td>
                            <td>{{ \Carbon\Carbon::parse($b->tgl_pinjam)->format('d M Y') }}</td>
                            <td>
                                @if($b->status == 'menunggu')
                                    <span class="badge badge-warning text-capitalize">Menunggu</span>
                                @elseif($b->status == 'disetujui')
                                    <span class="badge badge-success text-capitalize">Disetujui</span>
                                @else
                                    <span class="badge badge-danger text-capitalize">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($b->status == 'menunggu')
                                <div class="d-flex">
                                    <form action="{{ route('adminlab.updateStatus', $b->id) }}" method="POST" class="mr-2">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="disetujui">
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setujui peminjaman ini?')">Setujui</button>
                                    </form>

                                    <form action="{{ route('adminlab.updateStatus', $b->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="ditolak">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                                    </form>
                                </div>
                                @else
                                    <span class="text-muted text-capitalize">{{ $b->status }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada peminjaman baru.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection