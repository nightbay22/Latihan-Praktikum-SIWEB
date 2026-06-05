<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Product
 * Relasi:
 *   - Many Products -> One Category (belongsTo)
 *   - Many Products -> One Brand (belongsTo)
 */
class Product extends Model
{
    protected $fillable = [
        'nama_product',
        'category_id',
        'brand_id',
        'harga',
        'stok',
        'deskripsi',
        'gambar',
    ];

    /**
     * Relasi: Product milik satu Category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Relasi: Product milik satu Brand
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'brand_id');
    }
}
