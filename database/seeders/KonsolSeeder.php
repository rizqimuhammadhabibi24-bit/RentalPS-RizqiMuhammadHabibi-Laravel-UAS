<?php

namespace Database\Seeders;

use App\Models\Konsol;
use Illuminate\Database\Seeder;

class KonsolSeeder extends Seeder
{
    public function run(): void
    {
        // Data konsol mengikuti data asli dari proyek Native Rental PS.
        // updateOrCreate memastikan data lama ikut diperbarui, bukan hanya ditambahkan.
    $dataKonsol = [
    [
        'nama_konsol' => 'PlayStation 2 - Room A',
        'tipe' => 'PS2 Slim',
        'harga_sewa' => 5000,
        'status' => 'Tersedia',
        'gambar' => 'img/konsol/ps2_slim.jpg.jfif',
        'stok_total' => 1,
        'stok_tersedia' => 1,
     ],
    [
        'nama_konsol' => 'PlayStation 2 - Room B',
        'tipe' => 'PS2 Fat',
        'harga_sewa' => 5000,
        'status' => 'Tersedia',
        'gambar' => 'img/konsol/ps2_fat.jpg.jfif',
        'stok_total' => 1,
        'stok_tersedia' => 1,
     ],
    [
        'nama_konsol' => 'PlayStation 3 - Room A',
        'tipe' => 'PS3 Slim',
        'harga_sewa' => 10000,
        'status' => 'Disewa',
        'gambar' => 'img/konsol/ps3_slim.jpg.jfif',
        'stok_total' => 1,
        'stok_tersedia' => 0,
    ],
     [
        'nama_konsol' => 'PlayStation 3 - Room B',
        'tipe' => 'PS3 Super Slim',
        'harga_sewa' => 10000,
        'status' => 'Tersedia',
        'gambar' => 'img/konsol/ps3_super_slim.jpg.jfif',
        'stok_total' => 1,
        'stok_tersedia' => 1,
     ],
    [
        'nama_konsol' => 'PlayStation 4 - Room A',
        'tipe' => 'PS4 Slim',
        'harga_sewa' => 15000,
        'status' => 'Tersedia',
        'gambar' => 'img/konsol/ps4_slim.jpg.jfif',
        'stok_total' => 1,
        'stok_tersedia' => 1,
     ],
    [
        'nama_konsol' => 'PlayStation 4 - Room B',
        'tipe' => 'PS4 Fat',
        'harga_sewa' => 15000,
        'status' => 'Disewa',
        'gambar' => 'img/konsol/ps4_fat.jpg.jfif',
        'stok_total' => 1,
        'stok_tersedia' => 0,
    ],
     [
        'nama_konsol' => 'PlayStation 4 Pro - Room A',
        'tipe' => 'PS4 Pro 4K',
        'harga_sewa' => 20000,
        'status' => 'Tersedia',
        'gambar' => 'img/konsol/ps4_pro.jpg.jfif',
        'stok_total' => 1,
        'stok_tersedia' => 1,
     ],
    [
        'nama_konsol' => 'PlayStation 5 - Room A',
        'tipe' => 'PS5 Digital Edition',
        'harga_sewa' => 25000,
        'status' => 'Tersedia',
        'gambar' => 'img/konsol/ps5_digital.jpg.jfif',
        'stok_total' => 1,
        'stok_tersedia' => 1,
     ],
    [
        'nama_konsol' => 'PlayStation 5 - Room B',
        'tipe' => 'PS5 Disc Edition',
        'harga_sewa' => 30000,
        'status' => 'Disewa',
        'gambar' => 'img/konsol/ps5_disc.jpg.jfif',
        'stok_total' => 1,
        'stok_tersedia' => 0,
    ],
];

foreach ($dataKonsol as $data) {
    Konsol::updateOrCreate(
        ['nama_konsol' => $data['nama_konsol']],
        $data
    );
}
    }
}
