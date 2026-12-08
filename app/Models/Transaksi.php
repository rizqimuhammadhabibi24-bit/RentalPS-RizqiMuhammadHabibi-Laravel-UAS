<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transaksi extends Model {
 protected $table='transaksi'; protected $fillable=['kode_transaksi','user_id','pelanggan_id','tanggal_sewa','tanggal_rencana_kembali','total_bayar','status','catatan','dikembalikan_pada'];
 protected $casts=['tanggal_sewa'=>'datetime','tanggal_rencana_kembali'=>'datetime','dikembalikan_pada'=>'datetime'];
 public function user(){return $this->belongsTo(User::class);} public function pelanggan(){return $this->belongsTo(Pelanggan::class);} public function detail(){return $this->hasMany(DetailTransaksi::class);}
}
