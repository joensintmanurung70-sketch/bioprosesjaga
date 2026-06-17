<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    // Mengizinkan mass assignment untuk kolom-kolom berikut
    protected $fillable = [
        'user_id',
        'nim',
        'nama_mahasiswa',
        'nama_alat',
        'tgl_pinjam',
        'tgl_kembali',
        'status',
        'catatan',
    ];

    /**
     * Relasi ke User (opsional)
     * Jika Anda memiliki kolom user_id di tabel borrowings
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}