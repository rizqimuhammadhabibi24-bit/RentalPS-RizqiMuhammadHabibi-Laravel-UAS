<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
Schema::create('detail_transaksi', function (Blueprint $table) {
    $table->id();
    $table->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
    $table->foreignId('konsol_id')->nullable()->constrained('konsol')->nullOnDelete();
    $table->string('nama_konsol');
    $table->string('tipe');
    $table->unsignedInteger('harga_per_jam');
    $table->unsignedInteger('durasi_jam');
    $table->unsignedInteger('jumlah')->default(1);
    $table->unsignedBigInteger('subtotal');
    $table->timestamps();
});
}

public function down(): void
{
Schema::dropIfExists('detail_transaksi');
    }
};
