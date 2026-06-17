<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tool;
use Illuminate\Support\Facades\DB;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        // Mencari ID lab pertama, jika belum ada seeder lab, otomatis dibuatkan dummy-nya agar tidak error foreign key
        $labId = DB::table('labs')->first()->id ?? DB::table('labs')->insertGetId([
            'name' => 'Laboratorium Teknik Bioproses',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $tools = [
            [
                'lab_id' => $labId,
                'name' => 'Mikroskop Binokuler',
                'code' => 'MK-001',
                'quantity' => 5,
                'quantity_available' => 4,
                'condition' => 'Baik',
                'active' => true,
            ],
            [
                'lab_id' => $labId,
                'name' => 'Sentrifugasi',
                'code' => 'SF-001',
                'quantity' => 2,
                'quantity_available' => 0, // 0 artinya stok habis/sedang dipinjam
                'condition' => 'Baik',
                'active' => true,
            ],
            [
                'lab_id' => $labId,
                'name' => 'Autoclave',
                'code' => 'AC-001',
                'quantity' => 3,
                'quantity_available' => 3,
                'condition' => 'Baik',
                'active' => true,
            ],
        ];

        foreach ($tools as $tool) {
            // Menggunakan updateOrCreate supaya jika dijalankan berkali-kali tidak duplikat
            Tool::updateOrCreate(['code' => $tool['code']], $tool);
        }
    }
}