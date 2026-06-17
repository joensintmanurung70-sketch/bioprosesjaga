@extends('layouts.guest_layout')

@section('content')
<div class="container py-5">
    <h3 class="mb-4">Formulir Peminjaman Alat</h3>
    
   <form action="{{ route('mahasiswa.cetak-form') }}" method="POST">
    @csrf
        <div class="card p-4 shadow-sm">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" name="nim" id="nim" class="form-control" placeholder="Masukkan NIM Anda" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
                    <small class="text-muted" style="font-size: 0.85em;">* Isi dengan nama lengkap Anda</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="nama_alat" class="form-label">Nama Alat yang Dipinjam</label>
                <input type="text" name="nama_alat" id="nama_alat" class="form-control" placeholder="Ketik nama alat..." required>
                <small class="text-muted">Pastikan mengetik nama alat dengan benar sesuai inventaris lab.</small>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Peminjaman</label>
                    <input type="date" name="tgl_pinjam" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pengembalian</label>
                    <input type="date" name="tgl_kembali" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 mt-3">Generate & Print Formulir</button>
        </div>
    </form>
</div>
@endsection