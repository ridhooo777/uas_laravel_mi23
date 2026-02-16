<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_produk',
        'deskripsi_produk',
        'gambar',
        // 'harga', // Not strictly required by UAS but usually good for products
        // 'kategori_id' // Might be needed for category relationship?
    ];
}
