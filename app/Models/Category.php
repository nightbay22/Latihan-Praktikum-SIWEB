<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Category
 * Relasi: One Category -> Many Products
 */
class Category extends Model
{
    protected $fillable = ['nama_category'];

    /**
     * Relasi One to Many: Satu Category memiliki banyak Product
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
