@extends('layouts.guest_layout')

@section('content')
<div class="container py-4">
    <h3 class="mb-1" style="font-weight: 700;">Katalog Alat Laboratorium</h3>
    <p class="text-muted mb-4 small">Status ketersediaan alat secara real-time:</p>

    <div class="row">
        @foreach($tools as $tool)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; overflow: hidden;">
                <img src="{{ !empty($tool['image']) ? asset('storage/' . $tool['image']) : 'https://via.placeholder.com/400x140?text=' . urlencode($tool['name'] ?? 'Alat') }}" 
                     class="card-img-top" 
                     alt="{{ $tool['name'] ?? 'Alat Laboratorium' }}" 
                     style="object-fit: cover; height: 140px;">
                     
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-title mb-0" style="font-weight: 600; font-size: 15px;">{{ $tool['name'] ?? 'Tanpa Nama' }}</h6>
                        
                        @if(($tool['quantity_available'] ?? 0) > 0)
                            <span class="badge bg-success" style="font-size: 11px; padding: 4px 8px;">Tersedia</span>
                        @else
                            <span class="badge bg-danger" style="font-size: 11px; padding: 4px 8px;">Dipinjam</span>
                        @endif
                    </div>
                    <hr class="text-muted my-2" style="opacity: 0.15;">
                    
                    <div class="row text-center mt-2">
                        <div class="col-4 border-end">
                            <span class="fw-bold text-dark d-block" style="font-size: 14px;">{{ $tool['quantity'] ?? 0 }}</span>
                            <span class="text-muted d-block" style="font-size: 10px;">Jumlah Alat</span>
                        </div>
                        <div class="col-4 border-end">
                            <span class="fw-bold text-success d-block" style="font-size: 14px;">{{ $tool['quantity_available'] ?? 0 }}</span>
                            <span class="text-muted d-block" style="font-size: 10px;">Tersedia</span>
                        </div>
                        <div class="col-4">
                            <span class="fw-bold text-danger d-block" style="font-size: 14px;">{{ ($tool['quantity'] ?? 0) - ($tool['quantity_available'] ?? 0) }}</span>
                            <span class="text-muted d-block" style="font-size: 10px;">Dipinjam</span>
                        </div>
                    </div>

                    @if(($tool['quantity_available'] ?? 0) > 0)
                        <a href="{{ route('mahasiswa.peminjaman.form', ['nama_alat' => $tool['name'] ?? '']) }}" 
                           class="btn btn-success btn-sm w-100 mt-3" 
                           style="font-size: 12px; font-weight: 600; border-radius: 8px; padding: 8px;">
                            PINJAM ALAT
                        </a>
                    @else
                        <button class="btn btn-secondary btn-sm w-100 mt-3" style="font-size: 12px; font-weight: 600; border-radius: 8px; padding: 8px;" disabled>
                            STOK HABIS
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <a href="{{ route('mahasiswa.peminjaman.form') }}" 
       class="btn btn-success shadow d-flex align-items-center justify-content-center" 
       style="position: fixed; bottom: 30px; right: 30px; z-index: 1000; padding: 12px 22px; border-radius: 50px; font-weight: 600; text-decoration: none; color: white; font-size: 14px;">
       <i class="bi bi-plus-lg me-2"></i> Peminjaman Alat
    </a>
</div>
@endsection