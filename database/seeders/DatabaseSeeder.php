<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing; // Import model peminjaman
use Illuminate\Http\Request;

class AdminLabController extends Controller
{
    public function index()
    {
        // Hitung total peminjaman berdasarkan status untuk mengisi kotak counter dashboard
        // Variabel disesuaikan dengan template blade yang memanggil $countPending
        $countPending = Borrowing::where('status', 'menunggu')->count();
        $countBorrowed = Borrowing::where('status', 'disetujui')->count();

        // Ambil data antrean terbaru untuk ditampilkan pada tabel dashboard admin lab
        $recentBorrowings = Borrowing::where('status', 'menunggu')
                                     ->orderBy('created_at', 'desc')
                                     ->take(5)
                                     ->get();

        // Kirim semua variabel ke view dashboard admin lab yang benar (adminlab.dashboard_adminlab)
        return view('admin.adminlab.dashboard_adminlab', compact('countPending', 'countBorrowed', 'recentBorrowings'));
    }

    // Fungsi aksi ketika admin mengklik tombol Setujui / Tolak
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak'
        ]);

        $borrowing = Borrowing::findOrFail($id);
        $borrowing->status = $request->status;
        $borrowing->save();

        return redirect()->back()->with('success', 'Status peminjaman berhasil diperbarui!');
    }
}