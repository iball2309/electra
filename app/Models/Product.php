<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
    ];

    // Produk dimiliki oleh satu penjual
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Produk memiliki satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
