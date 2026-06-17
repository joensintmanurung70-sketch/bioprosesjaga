@extends('layouts.guest_layout')

@section('content')
<div class="container py-5">
    <h3 class="mb-4" style="font-weight: 700;">Formulir Peminjaman Alat</h3>
    
    <form action="{{ route('mahasiswa.peminjaman.store') }}" method="POST">
        @csrf
        <div class="card p-4 shadow-sm border-0" style="border-radius: 12px;">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nim" class="form-label" style="font-weight: 600;">NIM</label>
                    <input type="text" name="nim" id="nim" class="form-control" 
                           value="{{ auth()->user()->nim ?? old('nim') }}" 
                           placeholder="Masukkan NIM Anda" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label" style="font-weight: 600;">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control" 
                           value="{{ auth()->user()->name ?? old('nama') }}" 
                           placeholder="Masukkan nama lengkap Anda" required>
                    <small class="text-muted" style="font-size: 0.85em;">* Isi dengan nama lengkap Anda</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="nama_alat" class="form-label" style="font-weight: 600;">Nama Alat yang Dipinjam</label>
                <input type="text" name="nama_alat" id="nama_alat" class="form-control {{ request('nama_alat') ? 'bg-light' : '' }}" 
                       value="{{ request('nama_alat') ?? old('nama_alat') }}" 
                       placeholder="Ketik nama alat..." 
                       {{ request('nama_alat') ? 'readonly' : '' }} required>
                
                @if(request('nama_alat'))
                    <small class="text-success" style="font-size: 0.85em;">
                        <i class="bi bi-check-circle-fill"></i> Alat berhasil dipilih secara otomatis dari katalog.
                    </small>
                @else
                    <small class="text-muted">Pastikan mengetik nama alat dengan benar sesuai inventaris lab.</small>
                @endif
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" style="font-weight: 600;">Tanggal Peminjaman</label>
                    <input type="date" name="tgl_pinjam" class="form-control" value="{{ old('tgl_pinjam') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" style="font-weight: 600;">Tanggal Pengembalian</label>
                    <input type="date" name="tgl_kembali" class="form-control" value="{{ old('tgl_kembali') }}" required>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 mt-3" style="font-weight: 600; padding: 10px; border-radius: 8px;">
                Kirim Permintaan Peminjaman Alat
            </button>
            
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-light w-100 mt-2" style="font-size: 14px; color: #6c757d; border-radius: 8px;">
                Batal dan Kembali
            </a>
        </div>
    </form>
</div>
@endsection