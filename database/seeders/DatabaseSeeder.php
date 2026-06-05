<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder
 * Seed semua data: Users, Categories, Brands, dan Products.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== USERS ====================
        // Akun demo (dari versi PHP Native)
        User::create([
            'name' => 'admin',
            'email' => 'admin@quadraplay.com',
            'password' => Hash::make('admin123'),
        ]);

        User::create([
            'name' => 'operator',
            'email' => 'operator@quadraplay.com',
            'password' => Hash::make('operator123'),
        ]);

        User::create([
            'name' => 'user',
            'email' => 'user@quadraplay.com',
            'password' => Hash::make('user123'),
        ]);

        // ==================== CATEGORIES (min 4 data) ====================
        $categories = [
            ['nama_category' => 'Console'],
            ['nama_category' => 'Aksesoris'],
            ['nama_category' => 'Game'],
            ['nama_category' => 'Paket Bundling'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // ==================== BRANDS (min 4 data) ====================
        $brands = [
            ['nama_brand' => 'Sony'],
            ['nama_brand' => 'DualSense'],
            ['nama_brand' => 'Hori'],
            ['nama_brand' => 'SteelSeries'],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }

        // ==================== PRODUCTS ====================
        $products = [
            [
                'nama_product' => 'PlayStation 3 Slim',
                'category_id' => 1, // Console
                'brand_id' => 1,    // Sony
                'harga' => 10000,
                'stok' => 4,
                'deskripsi' => 'Console klasik dengan library game legendaris.',
            ],
            [
                'nama_product' => 'PlayStation 4 Pro',
                'category_id' => 1, // Console
                'brand_id' => 1,    // Sony
                'harga' => 15000,
                'stok' => 5,
                'deskripsi' => 'Console populer dengan performa tinggi.',
            ],
            [
                'nama_product' => 'PlayStation 5',
                'category_id' => 1, // Console
                'brand_id' => 1,    // Sony
                'harga' => 25000,
                'stok' => 3,
                'deskripsi' => 'Next-gen console dengan performa terbaik.',
            ],
            [
                'nama_product' => 'DualSense Wireless Controller',
                'category_id' => 2, // Aksesoris
                'brand_id' => 2,    // DualSense
                'harga' => 5000,
                'stok' => 10,
                'deskripsi' => 'Controller wireless PS5 dengan haptic feedback.',
            ],
            [
                'nama_product' => 'Hori Fighting Stick',
                'category_id' => 2, // Aksesoris
                'brand_id' => 3,    // Hori
                'harga' => 8000,
                'stok' => 3,
                'deskripsi' => 'Arcade stick untuk game fighting.',
            ],
            [
                'nama_product' => 'SteelSeries Arctis Headset',
                'category_id' => 2, // Aksesoris
                'brand_id' => 4,    // SteelSeries
                'harga' => 7000,
                'stok' => 6,
                'deskripsi' => 'Headset gaming premium untuk PS5.',
            ],
            [
                'nama_product' => 'God of War Ragnarök',
                'category_id' => 3, // Game
                'brand_id' => 1,    // Sony
                'harga' => 5000,
                'stok' => 8,
                'deskripsi' => 'Game action-adventure eksklusif PlayStation.',
            ],
            [
                'nama_product' => 'PS5 + 2 Controller Bundle',
                'category_id' => 4, // Paket Bundling
                'brand_id' => 1,    // Sony
                'harga' => 35000,
                'stok' => 2,
                'deskripsi' => 'Paket PS5 lengkap dengan 2 controller DualSense.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
