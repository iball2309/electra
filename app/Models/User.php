<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
     use HasFactory, Notifiable;

    protected $fillable = [
        'name',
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

    // Relasi: Penjual memiliki banyak produk
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Relasi: Pembeli memiliki satu keranjang
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    // Relasi: Pembeli memiliki banyak pesanan
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Pemeriksaan role
    public function isPenjual(): bool
    {
        return $this->role === 'penjual';
    }

    public function isPembeli(): bool
    {
        return $this->role === 'pembeli';
    }
}
