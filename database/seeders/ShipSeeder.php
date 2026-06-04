<?php

namespace Database\Seeders;

use App\Models\Ship;
use Illuminate\Database\Seeder;

class ShipSeeder extends Seeder
{
    public function run(): void
    {
        // Contoh data yang kita ambil dari teks emailmu
        Ship::create(['nama_pt' => 'PT. ERSIHAN SATYAPRATAMA', 'nama_kapal' => 'SP 2201', 'status_pembayaran' => 'unpaid']);
        Ship::create(['nama_pt' => 'PT. ERSIHAN SATYAPRATAMA', 'nama_kapal' => 'ESP 2707', 'status_pembayaran' => 'unpaid']);
        Ship::create(['nama_pt' => 'PT. PELAYARAN KAPUAS JAYA SAMUDERA', 'nama_kapal' => 'JOHAN JAYA 155', 'status_pembayaran' => 'paid']);
        Ship::create(['nama_pt' => 'PT. PELAYARAN KAPUAS JAYA SAMUDERA', 'nama_kapal' => 'KAPUAS JAYA 3011', 'status_pembayaran' => 'unpaid']);
        Ship::create(['nama_pt' => 'PT. LEGASEA NUSANTARA LINES', 'nama_kapal' => 'LEGASEA 3001', 'status_pembayaran' => 'unpaid']);
    }
}
