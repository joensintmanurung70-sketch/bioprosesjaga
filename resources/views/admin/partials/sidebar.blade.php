<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    {{-- LOGIKA BARU: Jika Admin Lab, klik logo lari ke dashboard lab. Jika bukan, ke dashboard admin utama --}}
    <a class="sidebar-brand d-flex align-items-center justify-content-center" 
       href="{{ (Auth::check() && Auth::user()->role === 'admin_lab') ? route('adminlab.dashboard') : route('admin.dashboard') }}">
        <div class="sidebar-brand-icon">
            <i class="fas fa-flask" style="color: #C5E384;"></i>
        </div>
        <div class="sidebar-brand-text mx-3" style="color: #C5E384;">PANEL BIOPROSES</div>
    </a>

    <hr class="sidebar-divider my-0">

    {{-- LOGIKA BARU: Menu akan menyala (active) baik di URL admin maupun adminlab --}}
    <li class="nav-item {{ request()->is('admin/dashboard') || request()->is('adminlab/dashboard') ? 'active' : '' }}">
        
        {{-- LOGIKA BARU: Pemisahan link tujuan berdasarkan Role --}}
        @if(Auth::check() && Auth::user()->role === 'admin_lab')
            <a class="nav-link" href="{{ route('adminlab.dashboard') }}">
        @else
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
        @endif
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    {{-- Gunakan pengecekan role yang lebih aman --}}
    @if(Auth::check() && Auth::user()->role === 'super_admin')
    <hr class="sidebar-divider">
    <div class="sidebar-heading" style="color: rgba(197, 227, 132, 0.5)">Manajemen Konten</div>

    <li class="nav-item {{ request()->is('admin/heroes*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('heroes.index') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Beranda</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/profiles*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('profiles.index') }}">
            <i class="fas fa-fw fa-id-card"></i>
            <span>Profil</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/news*') || request()->is('admin/announcements*') || request()->is('admin/testimonials*') || request()->is('admin/cooperations*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->is('admin/news*') || request()->is('admin/announcements*') || request()->is('admin/testimonials*') || request()->is('admin/cooperations*') ? '' : 'collapsed' }}" 
           href="#" data-toggle="collapse" data-target="#collapseKabar">
            <i class="fas fa-fw fa-newspaper"></i>
            <span>Kabar Bioproses</span>
        </a>
        <div id="collapseKabar" class="collapse {{ request()->is('admin/news*') || request()->is('admin/announcements*') || request()->is('admin/testimonials*') || request()->is('admin/cooperations*') ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->is('admin/news*') ? 'active' : '' }}" href="{{ route('news.index') }}">Berita & Kegiatan</a>
                <a class="collapse-item {{ request()->is('admin/testimonials*') ? 'active' : '' }}" href="{{ route('testimonials.index') }}">Testimoni Alumni</a>
                <a class="collapse-item {{ request()->is('admin/cooperations*') ? 'active' : '' }}" href="{{ route('cooperations.index') }}">Kerja Sama Mitra</a>
            </div>
        </div>
    </li>

    <li class="nav-item {{ request()->is('admin/curriculums*') || request()->is('admin/lecturers*') || request()->is('admin/achievements*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->is('admin/curriculums*') || request()->is('admin/lecturers*') || request()->is('admin/achievements*') ? '' : 'collapsed' }}" 
           href="#" data-toggle="collapse" data-target="#collapseAkademik">
            <i class="fas fa-fw fa-graduation-cap"></i>
            <span>Akademik</span>
        </a>
        <div id="collapseAkademik" class="collapse {{ request()->is('admin/curriculums*') || request()->is('admin/lecturers*') || request()->is('admin/achievements*') ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->is('admin/curriculums*') ? 'active' : '' }}" href="{{ route('curriculums.index') }}">Kurikulum</a>
                <a class="collapse-item {{ request()->is('admin/lecturers*') ? 'active' : '' }}" href="{{ route('lecturers.index') }}">Dosen & Staff</a>
                <a class="collapse-item {{ request()->is('admin/achievements*') ? 'active' : '' }}" href="{{ route('achievements.index') }}">Prestasi</a>
            </div>
        </div>
    </li>

    <li class="nav-item {{ request()->is('admin/document_archives*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('document_archives.index') }}">
            <i class="fas fa-fw fa-file-archive"></i>
            <span>Dokumen</span>
        </a>
    </li>
    @endif

    <hr class="sidebar-divider">
    <div class="sidebar-heading" style="color: rgba(197, 227, 132, 0.5)">Operasional Lab</div>

    <li class="nav-item {{ request()->is('admin/labs*') || request()->is('admin/facilities*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->is('admin/labs*') || request()->is('admin/facilities*') ? '' : 'collapsed' }}" 
           href="#" data-toggle="collapse" data-target="#collapseLab"> 
            <i class="fas fa-fw fa-flask"></i>
            <span>Lab & Fasilitas</span>
        </a>
        <div id="collapseLab" class="collapse {{ request()->is('admin/labs*') || request()->is('admin/facilities*') ? 'show' : '' }}" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->is('admin/labs*') ? 'active' : '' }}" href="{{ route('labs.index') }}">Unit Laboratorium</a>
                <a class="collapse-item {{ request()->is('admin/facilities*') ? 'active' : '' }}" href="{{ route('facilities.index') }}">Ruangan & Sarana</a>
            </div>
        </div>
    </li>

    {{-- LOGIKA BARU: request()->is ditambahkan 'adminlab/*' agar menu tetap menyala saat diklik --}}
    <li class="nav-item {{ request()->is('admin/tools*') || request()->is('adminlab/tools*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('tools.index') }}">
            <i class="fas fa-fw fa-tools"></i>
            <span>Katalog Alat</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/borrowings*') || request()->is('adminlab/borrowings*') ? 'active' : '' }}">
  <a class="nav-link" href="{{ route('adminlab.index') }}">
    <i class="fas fa-fw fa-exchange-alt"></i>
    <span>Peminjaman Alat</span>
</a>
    </li>

    <li class="nav-item {{ request()->is('admin/external-borrowers*') || request()->is('adminlab/external-borrowers*') ? 'active' : '' }}">
        <a class="nav-link" href="#">
            <i class="fas fa-fw fa-users"></i>
            <span>Data Peminjam Luar</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/borrowings/report*') || request()->is('adminlab/borrowings/report*') ? 'active' : '' }}">
        <a class="nav-link" href="#">
            <i class="fas fa-fw fa-chart-line"></i>
            <span>Laporan Peminjaman</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>