@extends('layouts.admin') {{-- Sesuaikan dengan layout admin kamu --}}

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Daftar Riwayat Peminjaman Alat</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Semua Log Peminjaman</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Nama Alat</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Catatan Admin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $b)
                        <tr>
                            <td>{{ $b->nim }}</td>
                            <td>{{ $b->nama_mahasiswa }}</td>
                            <td>{{ $b->nama_alat }}</td>
                            <td>{{ \Carbon\Carbon::parse($b->tgl_pinjam)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($b->tgl_kembali)->format('d M Y') }}</td>
                            <td>
                                @if($b->status == 'menunggu')
                                    <span class="badge badge-warning text-capitalize">Menunggu</span>
                                @elseif($b->status == 'disetujui')
                                    <span class="badge badge-success text-capitalize">Disetujui</span>
                                @else
                                    <span class="badge badge-danger text-capitalize">Ditolak</span>
                                @endif
                            </td>
                            <td>{{ $b->catatan ?? '-' }}</td>
                            <td>
                               <form action="{{ route('admin.borrowings.updateStatus', $b->id) }}" method="POST">
    @csrf
    <input type="hidden" name="status" value="disetujui">
    <button type="submit" class="btn btn-sm btn-success">Setujui</button>
</form>

<form action="{{ route('adminlab.updateStatus', $b->id) }}" method="POST">
    @csrf
    @method('PATCH')
    <input type="hidden" name="status" value="disetujui">
    <button type="submit" class="btn btn-sm btn-success">Setujui</button>
</form>

<form action="{{ route('adminlab.updateStatus', $b->id) }}" method="POST">
    @csrf
    @method('PATCH')
    <input type="hidden" name="status" value="ditolak">
    <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
</form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada riwayat data peminjaman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection