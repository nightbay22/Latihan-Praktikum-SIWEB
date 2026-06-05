<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder
 * 
 * Menggantikan data user hardcode dari login.php versi PHP Native.
 * 
 * Akun demo asli (PHP Native):
 *   - admin    / admin123
 *   - operator / operator123
 *   - user     / user123
 * 
 * Di Laravel, password di-hash menggunakan bcrypt.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Admin (menggantikan $valid_users['admin'] = 'admin123')
        User::create([
            'name' => 'admin',
            'email' => 'admin@quadraplay.com',
            'password' => Hash::make('admin123'),
        ]);

        // Akun Operator (menggantikan $valid_users['operator'] = 'operator123')
        User::create([
            'name' => 'operator',
            'email' => 'operator@quadraplay.com',
            'password' => Hash::make('operator123'),
        ]);

        // Akun User (menggantikan $valid_users['user'] = 'user123')
        User::create([
            'name' => 'user',
            'email' => 'user@quadraplay.com',
            'password' => Hash::make('user123'),
        ]);
    }
}
