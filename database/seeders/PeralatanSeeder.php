<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Peralatan;

class PeralatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
        ['ALT-001', 'Osiloskop', 'Elektronik', 5, 'baik'],
        ['ALT-002', 'Multimeter', 'Elektronik', 10, 'baik'],
        ['ALT-003', 'Mikroskop', 'Optik', 4, 'baik'],
        ['ALT-004', 'Mikroskop Binokuler', 'Optik', 3, 'rusak_ringan'],
        ['ALT-005', 'Proyektor', 'Multimedia', 2, 'baik'],
        ['ALT-006', 'Laptop Praktikum', 'Komputer', 12, 'baik'],
        ['ALT-007', 'Kabel LAN 5m', 'Jaringan', 20, 'baik'],
        ['ALT-008', 'Router', 'Jaringan', 6, 'rusak_ringan'],
    ];
    foreach ($data as [$kode, $nama, $kat, $stok, $kondisi]) {
        Peralatan::create(['kode_alat' => $kode, 'nama_alat' => $nama, 'kategori' => $kat, 'stok' => $stok, 'kondisi' => $kondisi]);
    }
    }
}
