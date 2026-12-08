<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Konsol extends Model {
 protected $table='konsol';
 protected $fillable=['nama_konsol','tipe','harga_sewa','status','gambar','stok_total','stok_tersedia'];
 public function detailTransaksi(){return $this->hasMany(DetailTransaksi::class);}
 public function getTersediaAttribute(): bool {return $this->stok_tersedia>0;}
}
