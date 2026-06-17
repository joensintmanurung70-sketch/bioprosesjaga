<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Tool;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    /**
     * Menampilkan semua daftar riwayat peminjaman alat
     */
    public function index()
    {
        $borrowings = Borrowing::orderBy('created_at', 'desc')->get();
        return view('adminlab.index_adminlab', compact('borrowings'));
    }

    public function create()
    {
        return redirect()->route('adminlab.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'            => 'required',
            'nama_mahasiswa' => 'required',
            'nama_alat'      => 'required',
            'tgl_pinjam'     => 'required|date',
            'tgl_kembali'    => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        Borrowing::create([
            'nim'            => $request->nim,
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'nama_alat'      => $request->nama_alat,
            'tgl_pinjam'     => $request->tgl_pinjam,
            'tgl_kembali'    => $request->tgl_kembali,
            'status'         => 'disetujui',
        ]);

        return redirect()->route('adminlab.index')->with('success', 'Peminjaman berhasil dicatat oleh Admin.');
    }

    public function show(Borrowing $borrowing)
    {
        return view('admin.borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        return view('admin.borrowings.edit', compact('borrowing'));
    }

    /**
     * Memperbarui status dan otomatis memotong stok alat jika disetujui
     */
    public function update(Request $request, Borrowing $borrowing)
    {
        $request->validate([
            'status'  => 'required|in:menunggu,disetujui,ditolak',
            'catatan' => 'nullable|string'
        ]);

        // Logika Pengurangan Stok
        if ($request->status == 'disetujui' && $borrowing->status !== 'disetujui') {
            $tool = Tool::where('name', $borrowing->nama_alat)->first();
            
            if ($tool && $tool->quantity_available > 0) {
                $tool->decrement('quantity_available');
            } else {
                return redirect()->route('adminlab.index')->with('error', 'Stok alat tidak mencukupi atau alat tidak ditemukan!');
            }
        }

        $borrowing->update([
            'status'  => $request->status,
            'catatan' => $request->catatan
        ]);

        return redirect()->route('adminlab.index')->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(Borrowing $borrowing)
    {
        $borrowing->delete();
        return redirect()->route('adminlab.index')->with('success', 'Riwayat peminjaman berhasil dihapus dari sistem.');
    }
}