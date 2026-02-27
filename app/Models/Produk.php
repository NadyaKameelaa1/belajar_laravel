<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{   
    protected $table = 'produk'; // agar Eloquent ORM tidak membacanya sebagai "produks"

    protected $fillable = [
        'nama_produk',
        'harga',
        'deskripsi'
    ];

    public $timestamps = false; // agar timestamp tidak ditambahkan
}


