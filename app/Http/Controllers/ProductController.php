<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

/**
 * ProductController
 * Menampilkan data produk beserta relasi Category dan Brand.
 */
class ProductController extends Controller
{
    /**
     * Menampilkan semua produk dengan data Category dan Brand.
     * Menggunakan Eager Loading untuk menghindari N+1 query.
     */
    public function index()
    {
        // Ambil semua produk beserta relasi category dan brand
        $products = Product::with(['category', 'brand'])->get();

        // Ambil data category dan brand untuk referensi
        $categories = Category::all();
        $brands = Brand::all();

        return view('product', compact('products', 'categories', 'brands'));
    }
}
