<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Brand
 * Primary Key: brand_id (custom)
 * Relasi: One Brand -> Many Products
 */
class Brand extends Model
{
    // Custom primary key (bukan default 'id')
    protected $primaryKey = 'brand_id';

    protected $fillable = ['nama_brand'];

    /**
     * Relasi One to Many: Satu Brand memiliki banyak Product
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'brand_id', 'brand_id');
    }
}
