<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'nama_produk', 
        'kode_produk', 
        'stok', 
        'harga'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}



