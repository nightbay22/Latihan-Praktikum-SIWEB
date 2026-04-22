<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductsController extends Controller
{
    public function index() {
        $products = Product::with('user')->get();
        return view('dashboard', compact('products'));
    }
    
}