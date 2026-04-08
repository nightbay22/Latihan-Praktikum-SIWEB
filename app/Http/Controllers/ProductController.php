<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // === FITUR USER ===
    public function indexUser()
    {
        // Menampilkan seluruh produk beserta kategorinya
        $products = Product::with('categories')->get();
        return view('user.home', compact('products'));
    }

    // === FITUR ADMIN ===
    public function index()
    {
        $products = Product::with('categories')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $product = Product::create($request->only(['name', 'price']));
        // Menyimpan relasi many-to-many ke tabel pivot category_product
        $product->categories()->attach($request->categories); 
        return redirect()->route('products.index');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->only(['name', 'price']));
        // Mengupdate relasi many-to-many
        $product->categories()->sync($request->categories); 
        return redirect()->route('products.index');
    }

    public function destroy($id)
    {
        Product::destroy($id);
        return redirect()->route('products.index');
    }
}
