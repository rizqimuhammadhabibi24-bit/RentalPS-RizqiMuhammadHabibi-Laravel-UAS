<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

 protected $fillable = [
    'name',
     'username',
     'email',
     'password',
     'role',
   ];

 protected $hidden = [
  'password',
    'remember_token',
  ];

 protected function casts(): array
 {
     return [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
     ];
 }

// Pemeriksaan role mengikuti pola proyek referensi asisten dosen.
public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function pelanggan()
 {
    return $this->hasOne(Pelanggan::class);
 }

public function transaksi(): HasMany
{
        return $this->hasMany(Transaksi::class);
 }
}
