<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * ProductController - CRUD Produk
 * 
 * Menangani operasi CRUD (Create, Read, Update, Delete) untuk produk.
 * Termasuk fitur Upload Gambar menggunakan Storage Laravel.
 */
class ProductController extends Controller
{
    /**
     * READ - Menampilkan semua produk.
     * Semua user (admin & user) bisa mengakses.
     */
    public function index()
    {
        $products = Product::with(['category', 'brand'])->get();
        $categories = Category::withCount('products')->get();
        $brands = Brand::withCount('products')->get();

        return view('products.index', compact('products', 'categories', 'brands'));
    }

    /**
     * CREATE - Menampilkan form tambah produk.
     * Hanya admin yang bisa mengakses (dilindungi middleware role:admin).
     */
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();

        return view('products.create', compact('categories', 'brands'));
    }

    /**
     * STORE - Menyimpan produk baru ke database.
     * Termasuk Upload Gambar ke storage/app/public/products.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_product' => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'brand_id'     => 'required|exists:brands,brand_id',
            'harga'        => 'required|integer|min:0',
            'stok'         => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except('gambar');

        // Upload Gambar jika ada
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * EDIT - Menampilkan form edit produk.
     * Hanya admin yang bisa mengakses.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();

        return view('products.edit', compact('product', 'categories', 'brands'));
    }

    /**
     * UPDATE - Mengupdate data produk.
     * Termasuk mengganti gambar (hapus gambar lama jika ada gambar baru).
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'nama_product' => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'brand_id'     => 'required|exists:brands,brand_id',
            'harga'        => 'required|integer|min:0',
            'stok'         => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except('gambar');

        // Upload gambar baru jika ada
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama dari storage
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate!');
    }

    /**
     * DELETE - Menghapus produk dari database.
     * Termasuk menghapus file gambar dari storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus gambar dari storage jika ada
        if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
