<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan Katalog Alat (Dashboard Baru)
     */
    public function index()
    {
        // Pengecekan keamanan
        if (!session()->has('user_type') || session()->get('user_type') !== 'mahasiswa') {
            return redirect('/mybioproses-login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Contoh data alat (Nanti bisa diganti dengan \App\Models\Tool::all())
        $tools = [
            ['nama' => 'Mikroskop Binokuler', 'status' => 'Tersedia'],
            ['nama' => 'Sentrifugasi', 'status' => 'Dipinjam'],
            ['nama' => 'Autoclave', 'status' => 'Tersedia'],
        ];

        return view('mahasiswa.katalog_alat', compact('tools'));
    }

    /**
     * Menampilkan halaman formulir peminjaman
     */
    public function showForm()
    {
        return view('mahasiswa.peminjaman_alat');
    }

    /**
     * Proses Generate & Print Formulir
     */
    public function cetakForm(Request $request)
    {
        $validatedData = $request->validate([
            'nim'         => 'required',
            'nama'        => 'required',
            'nama_alat'   => 'required',
            'tgl_pinjam'  => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        return view('mahasiswa.cetak_peminjaman', ['data' => $validatedData]);
    }
}