<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrowing; // Sesuaikan dengan nama model peminjaman Anda

class AdminLabController extends Controller
{
    // Menampilkan daftar peminjaman yang menunggu (pending)
    public function index()
    {
        $borrowings = Borrowing::where('status', 'Pending')->get();
        return view('admin.lab.peminjaman', compact('borrowings'));
    }

    // Aksi untuk menyetujui atau menolak
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Dipinjam,Ditolak',
            'catatan' => 'nullable|string'
        ]);

        $borrowing = Borrowing::findOrFail($id);
        $borrowing->status = $request->status;
        $borrowing->catatan_laboran = $request->catatan;
        $borrowing->save();

        return redirect()->back()->with('success', 'Status berhasil diperbarui!');
    }
}