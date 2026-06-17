@extends('layouts.guest_layout')

@section('content')
<div class="container py-5">
    <h2 class="mb-3">Katalog Alat Laboratorium</h2>
    <p class="text-muted mb-4">Status ketersediaan alat secara real-time:</p>

    <div class="row">
        @foreach($tools as $tool)
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">{{ $tool['nama'] }}</h5>
                    <span class="badge {{ $tool['status'] == 'Tersedia' ? 'bg-success' : 'bg-danger' }}">
                        {{ $tool['status'] }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <a href="{{ route('mahasiswa.peminjaman.form') }}" 
       class="btn btn-success shadow d-flex align-items-center justify-content-center" 
       style="position: fixed; bottom: 30px; right: 30px; z-index: 1000; padding: 15px 25px; border-radius: 50px; font-weight: 600; text-decoration: none; color: white;">
       <i class="bi bi-plus-lg me-2"></i> Peminjaman Alat
    </a>
</div>
@endsection