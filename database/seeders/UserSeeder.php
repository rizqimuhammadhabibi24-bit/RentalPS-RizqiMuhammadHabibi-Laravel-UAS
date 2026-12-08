<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
    // Akun admin untuk mengelola data rental dan transaksi.
    User::updateOrCreate(
        ['username' => 'admin'],
        [
            'name' => 'Administrator Rental PS',
            'email' => 'admin@rentalps.test',
            'password' => 'admin12345',
            'role' => 'admin',
        ]
    );

    // Akun pengunjung untuk mencoba katalog, keranjang, dan checkout.
    User::updateOrCreate(
        ['username' => 'pengunjung'],
        [
            'name' => 'Pengunjung Rental PS',
            'email' => 'pengunjung@rentalps.test',
            'password' => 'user12345',
            'role' => 'user',
        ]
    );
   }
 }
