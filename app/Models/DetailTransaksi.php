<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DetailTransaksi extends Model { protected $table='detail_transaksi'; protected $fillable=['transaksi_id','konsol_id','nama_konsol','tipe','harga_per_jam','durasi_jam','jumlah','subtotal']; public function transaksi(){return $this->belongsTo(Transaksi::class);} public function konsol(){return $this->belongsTo(Konsol::class);} }
