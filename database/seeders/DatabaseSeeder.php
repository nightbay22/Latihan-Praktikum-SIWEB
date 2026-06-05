<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== USERS (dengan Role) ====================
        User::create([
            'name' => 'admin',
            'email' => 'admin@quadraplay.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',       // Role Admin - bisa CRUD
        ]);

        User::create([
            'name' => 'operator',
            'email' => 'operator@quadraplay.com',
            'password' => Hash::make('operator123'),
            'role' => 'admin',       // Role Admin
        ]);

        User::create([
            'name' => 'user',
            'email' => 'user@quadraplay.com',
            'password' => Hash::make('user123'),
            'role' => 'user',        // Role User - hanya bisa lihat
        ]);

        // ==================== CATEGORIES (min 4) ====================
        Category::create(['nama_category' => 'Console']);
        Category::create(['nama_category' => 'Aksesoris']);
        Category::create(['nama_category' => 'Game']);
        Category::create(['nama_category' => 'Paket Bundling']);

        // ==================== BRANDS (min 4) ====================
        Brand::create(['nama_brand' => 'Sony']);
        Brand::create(['nama_brand' => 'DualSense']);
        Brand::create(['nama_brand' => 'Hori']);
        Brand::create(['nama_brand' => 'SteelSeries']);

        // ==================== PRODUCTS ====================
        $products = [
            ['nama_product' => 'PlayStation 3 Slim',          'category_id' => 1, 'brand_id' => 1, 'harga' => 10000, 'stok' => 4,  'deskripsi' => 'Console klasik dengan library game legendaris.'],
            ['nama_product' => 'PlayStation 4 Pro',           'category_id' => 1, 'brand_id' => 1, 'harga' => 15000, 'stok' => 5,  'deskripsi' => 'Console populer dengan performa tinggi.'],
            ['nama_product' => 'PlayStation 5',               'category_id' => 1, 'brand_id' => 1, 'harga' => 25000, 'stok' => 3,  'deskripsi' => 'Next-gen console dengan performa terbaik.'],
            ['nama_product' => 'DualSense Wireless Controller','category_id' => 2, 'brand_id' => 2, 'harga' => 5000,  'stok' => 10, 'deskripsi' => 'Controller wireless PS5 dengan haptic feedback.'],
            ['nama_product' => 'Hori Fighting Stick',         'category_id' => 2, 'brand_id' => 3, 'harga' => 8000,  'stok' => 3,  'deskripsi' => 'Arcade stick untuk game fighting.'],
            ['nama_product' => 'SteelSeries Arctis Headset',  'category_id' => 2, 'brand_id' => 4, 'harga' => 7000,  'stok' => 6,  'deskripsi' => 'Headset gaming premium untuk PS5.'],
            ['nama_product' => 'God of War Ragnarök',         'category_id' => 3, 'brand_id' => 1, 'harga' => 5000,  'stok' => 8,  'deskripsi' => 'Game action-adventure eksklusif PlayStation.'],
            ['nama_product' => 'PS5 + 2 Controller Bundle',   'category_id' => 4, 'brand_id' => 1, 'harga' => 35000, 'stok' => 2,  'deskripsi' => 'Paket PS5 lengkap dengan 2 controller DualSense.'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
