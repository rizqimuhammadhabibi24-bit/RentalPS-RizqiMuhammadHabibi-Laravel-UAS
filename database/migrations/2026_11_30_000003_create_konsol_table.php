<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('konsol', function (Blueprint $table) {
        $table->id();
        $table->string('nama_konsol', 100);
        $table->string('tipe', 50);
        $table->unsignedInteger('harga_sewa');
        $table->string('status', 20)->default('Tersedia');
        $table->string('gambar')->nullable();
        // Stok untuk proses checkout mengurangi ketersediaan stoknya
        $table->unsignedInteger('stok_total')->default(1);
        $table->unsignedInteger('stok_tersedia')->default(1);
        $table->timestamps();
    });
}

public function down(): void
 {
    Schema::dropIfExists('konsol');
 }
};
