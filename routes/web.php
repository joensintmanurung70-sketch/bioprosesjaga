<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\LecturerController;
use App\Http\Controllers\Admin\CooperationController;
use App\Http\Controllers\Admin\CurriculumController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\NewsCategoryController;
use App\Http\Controllers\Admin\ToolController;
use App\Http\Controllers\Admin\BorrowingController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\LabController;
use App\Http\Controllers\Admin\DocumentArchiveController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Mahasiswa\PeminjamanController;
use App\Http\Controllers\Admin\AdminLabController; // Pastikan controller ini sudah ada

// ========================================================
// 1. JALUR PUBLIK (GUEST)
// ========================================================
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/profil-bioproses', [PublicController::class, 'profilBioproses'])->name('guest.profil_bioproses');
Route::get('/dosen-staff', [PublicController::class, 'dosenStaff'])->name('public.dosen_staff');
Route::get('/staff-detail/{id}', [PublicController::class, 'lecturerDetail'])->name('public.staff.detail');
Route::get('/berita', [PublicController::class, 'news'])->name('public.news');
Route::get('/berita/{id}', [PublicController::class, 'showNews'])->name('public.news.show');
Route::get('/prestasi', [PublicController::class, 'prestasi'])->name('public.prestasi');
Route::get('/kurikulum', [PublicController::class, 'kurikulum'])->name('public.kurikulum');
Route::get('/dokumen', [PublicController::class, 'archives'])->name('public.archives');
Route::get('/unit-laboratorium', [PublicController::class, 'allLabs'])->name('public.labs');
Route::get('/unit-laboratorium/{slug}', [PublicController::class, 'showLab'])->name('public.lab.show');
Route::get('/ruangan-sarana', [PublicController::class, 'allFacilities'])->name('public.facilities');
Route::get('/mitra-kerjasama', [PublicController::class, 'allMitra'])->name('public.mitra.index');
Route::get('/mitra-detail/{id}', [PublicController::class, 'showMitra'])->name('public.mitra.show');
Route::get('/testimoni-alumni', [PublicController::class, 'allTestimonials'])->name('public.testimoni.index');
Route::get('/beasiswa', [PublicController::class, 'beasiswa'])->name('public.beasiswa');
Route::get('/testimoni-alumni/{id}', [PublicController::class, 'showTestimonial'])->name('public.testimoni.show');
Route::get('/peminjaman-alat', [PublicController::class, 'peminjamanAlat'])->name('public.peminjaman');

// Login Mahasiswa
Route::get('/mybioproses-login', [AuthController::class, 'showLoginMahasiswa'])->name('mahasiswa.login');
Route::post('/mybioproses-login', [AuthController::class, 'loginMahasiswa'])->name('mybioproses.login.submit');

// Dashboard Mahasiswa
Route::get('/dashboard-mahasiswa', [PeminjamanController::class, 'index'])->name('mahasiswa.dashboard');
Route::get('/peminjaman-alat/form', [PeminjamanController::class, 'showForm'])->name('mahasiswa.peminjaman.form');
Route::post('/cetak-form', [PeminjamanController::class, 'cetakForm'])->name('mahasiswa.cetak-form');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========================================================
// 3. JALUR AUTH (ADMIN LOGIN)
// ========================================================
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ========================================================
// 4. JALUR ADMIN (WAJIB LOGIN & SESUAI ROLE)
// ========================================================
Route::middleware(['auth', 'role:super_admin,admin_lab'])->prefix('admin')->group(function () {
    
    // Dashboard untuk semua admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Akses khusus Super Admin
    Route::middleware(['role:super_admin'])->group(function () {
        Route::resource('profiles', ProfileController::class);
        Route::resource('lecturers', LecturerController::class);
        Route::resource('news', NewsController::class);
        Route::resource('news_categories', NewsCategoryController::class); 
        Route::resource('achievements', AchievementController::class);
        Route::resource('labs', LabController::class);
        Route::resource('students', StudentController::class);
        Route::resource('heroes', HeroController::class);
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('facilities', FacilityController::class);
        Route::resource('curriculums', CurriculumController::class);
        Route::resource('subjects', SubjectController::class);
        Route::post('/curriculums/{curriculum}/semester/{semester}', [CurriculumController::class, 'updateSemester'])->name('curriculums.updateSemester');

Route::resource('admin/cooperations', App\Http\Controllers\Admin\CooperationController::class)
    ->names('cooperations');
        });

    // Akses khusus Admin Lab (Persetujuan Peminjaman)
    Route::middleware(['role:admin_lab'])->group(function () {
        Route::resource('tools', ToolController::class);
        Route::resource('borrowings', BorrowingController::class);
        // Tambahkan rute khusus persetujuan laboran di sini nanti
    });

    // Resource yang bisa diakses keduanya (jika diperlukan)
    Route::resource('document_archives', DocumentArchiveController::class);
    Route::get('/document_archives/{documentArchive}/download', [DocumentArchiveController::class, 'download'])->name('document_archives.download');
    Route::post('/upload-image', [App\Http\Controllers\UploadController::class, 'upload'])->name('ckeditor.upload');
    Route::get('/beranda/edit', [ProfileController::class, 'index'])->name('beranda.edit');
    Route::get('/profil/edit', [ProfileController::class, 'index'])->name('profil.edit');
});