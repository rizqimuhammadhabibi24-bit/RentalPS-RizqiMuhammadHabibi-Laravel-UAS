<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pelanggan extends Model { protected $table='pelanggan'; protected $fillable=['user_id','nik','nama','no_hp','alamat']; public function user(){return $this->belongsTo(User::class);} public function transaksi(){return $this->hasMany(Transaksi::class);} }
