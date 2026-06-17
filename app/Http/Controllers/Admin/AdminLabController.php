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
        $countPending = Borrowing::where('status', 'menunggu')->count();
        $countActive = Borrowing::where('status', 'disetujui')->count();

        // Diubah menjadi $borrowings agar cocok dengan @forelse($borrowings as $b) di file blade kamu
        $borrowings = Borrowing::where('status', 'menunggu')
                               ->orderBy('created_at', 'desc')
                               ->take(5)
                               ->get();

        // Memanggil view langsung ke folder views/adminlab/dashboard_adminlab.blade.php
        return view('adminlab.dashboard_adminlab', compact('countPending', 'countActive', 'borrowings'));
    }

    // Fungsi aksi ketika admin mengklik tombol Setujui / Tolak
public function updateStatus(Request $request, $id)
{
    $request->validate(['status' => 'required|in:disetujui,ditolak']);
    
    $borrowing = \App\Models\Borrowing::findOrFail($id);
    $tool = \App\Models\Tool::findOrFail($borrowing->tool_id);

    // Jika admin menyetujui
    if ($request->status == 'disetujui' && $borrowing->status !== 'disetujui') {
        // Cek apakah stok masih ada
        if ($tool->quantity_available > 0) {
            $tool->decrement('quantity_available'); // Kurangi stok
            $borrowing->status = 'disetujui';
        } else {
            return back()->with('error', 'Stok alat tidak mencukupi!');
        }
    } else {
        $borrowing->status = $request->status;
    }

    $borrowing->save();
    return back()->with('success', 'Status berhasil diperbarui!');
}
}