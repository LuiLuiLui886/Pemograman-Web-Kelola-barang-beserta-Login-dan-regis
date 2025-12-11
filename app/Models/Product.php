<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Ini daftar kolom yang boleh diisi oleh user
    protected $fillable = [
        'name',
        'toko',         // Sesuai input di create.blade.php
        'price',
        'stok',         // Sesuai input di create.blade.php
        'description',
    ];
}
