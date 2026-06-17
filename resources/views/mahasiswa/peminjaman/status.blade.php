@extends('layouts.master') 

@section('content')
<div class="container-fluid mt-4">
    <h1 class="h3 mb-4 text-success font-weight-bold">Status Peminjaman Alat</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="bg-success text-white">
                    <tr>
                        <th>Alat yang Dipinjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Unduh Berkas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr>
                        <td>{{ $b->nama_alat }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->tgl_pinjam)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->tgl_kembali)->format('d M Y') }}</td>
                        <td>
                            @if($b->status == 'menunggu')
                                <span class="badge badge-warning p-2">Menunggu Konfirmasi</span>
                            @elseif($b->status == 'disetujui')
                                <span class="badge badge-success p-2">Disetujui</span>
                            @else
                                <span class="badge badge-danger p-2">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            @if($b->status == 'disetujui')
                                <a href="{{ route('mahasiswa.peminjaman.download', $b->id) }}" class="btn btn-sm btn-primary" target="_blank">
                                    <i class="fa fa-download"></i> Unduh Formulir
                                </a>
                            @else
                                <button class="btn btn-sm btn-secondary" disabled>Terkunci</button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada riwayat peminjaman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection