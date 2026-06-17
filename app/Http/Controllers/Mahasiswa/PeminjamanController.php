<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tool; 
use App\Models\Borrowing;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan Katalog Alat (Dashboard Baru)
     */
    public function index()
    {
        // Pengecekan keamanan bawaan sistem login kamu
        if (!session()->has('user_type') || session()->get('user_type') !== 'mahasiswa') {
            return redirect('/mybioproses-login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Mengambil data alat asli dari database yang berstatus aktif
        $tools = Tool::where('active', true)->get();

        return view('mahasiswa.katalog_alat', compact('tools'));
    }

    /**
     * Menampilkan halaman formulir peminjaman
     */
    public function showForm()
    {
        if (!session()->has('user_type') || session()->get('user_type') !== 'mahasiswa') {
            return redirect('/mybioproses-login')->with('error', 'Silakan login terlebih dahulu.');
        }
        return view('mahasiswa.peminjaman_alat');
    }

    /**
     * Proses Generate & Simpan Formulir ke Antrean Admin Lab
     */
    public function cetakForm(Request $request)
    {
        // 1. Validasi input formulir
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'nama_alat' => 'required', 
        ]);

        // 2. Simpan data peminjaman ke tabel borrowings dengan status 'menunggu'
        Borrowing::create([
            'nim'            => $request->nim,
            'nama_mahasiswa' => $request->nama,
            'nama_alat'      => $request->nama_alat, 
            'tgl_pinjam'     => $request->tgl_pinjam,
            'tgl_kembali'    => $request->tgl_kembali,
            'status'         => 'menunggu', 
        ]);

        // 3. Alihkan kembali ke dashboard mahasiswa dengan pesan sukses banner
        return redirect()->route('mahasiswa.dashboard')->with('success', 'Permintaan peminjaman berhasil dikirim! Silakan tunggu konfirmasi dari Admin Lab.');
    }

    /**
     * REVISI BARU: Menampilkan riwayat log status peminjaman mahasiswa
     */
// Di dalam App\Http\Controllers\Mahasiswa\PeminjamanController.php

public function statusLog()
{
    if (!session()->has('user_type') || session()->get('user_type') !== 'mahasiswa') {
        return redirect('/mybioproses-login')->with('error', 'Silakan login terlebih dahulu.');
    }

    // Ambil NIM dari session (pastikan saat login mahasiswa, NIM disimpan di session)
    $nimMahasiswa = session()->get('nim'); 

    // Filter hanya peminjaman milik mahasiswa tersebut
    $borrowings = Borrowing::where('nim', $nimMahasiswa)
                            ->orderBy('created_at', 'desc')
                            ->get();

    return view('mahasiswa.peminjaman.status', compact('borrowings'));
}

    /**
     * REVISI BARU: Mengunduh / Cetak Formulir Surat Peminjaman jika disetujui
     */
    public function downloadForm($id)
    {
        if (!session()->has('user_type') || session()->get('user_type') !== 'mahasiswa') {
            return redirect('/mybioproses-login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $borrowing = Borrowing::findOrFail($id);

        // Jika status belum disetujui, tolak akses download secara paksa
        if ($borrowing->status !== 'disetujui') {
            return redirect()->back()->with('error', 'Unduhan diblokir! Formulir belum disetujui oleh Admin Lab.');
        }

        return view('mahasiswa.peminjaman.cetak_dokumen', compact('borrowing'));
    }
}