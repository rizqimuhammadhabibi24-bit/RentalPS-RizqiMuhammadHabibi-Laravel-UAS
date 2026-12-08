<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('transaksi', function (Blueprint $table) {
        $table->id();
     $table->string('kode_transaksi', 40)->unique();
      $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
      $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
       $table->dateTime('tanggal_sewa');
        $table->dateTime('tanggal_rencana_kembali')->nullable();
        $table->unsignedBigInteger('total_bayar');
        $table->enum('status', ['Berjalan', 'Selesai', 'Dibatalkan'])->default('Berjalan');
        $table->text('catatan')->nullable();
        $table->dateTime('dikembalikan_pada')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
