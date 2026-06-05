# QuadraPlay - Sistem Manajemen Penyewaan PlayStation (Laravel)

## Deskripsi
Website sistem manajemen penyewaan PlayStation yang telah dikonversi dari **PHP Native** ke **Laravel Framework**.

**Study Case:** Sistem Penyewaan PlayStation (PS Rental)

---

## Konversi PHP Native → Laravel

### Perubahan Struktur

| Aspek | PHP Native | Laravel |
|-------|-----------|---------|
| **Routing** | File langsung (`login.php`, `index.php`) | `routes/web.php` dengan named routes |
| **Controller** | Logika di dalam file PHP | `DashboardController.php` |
| **View** | HTML + PHP campur (`<?php ?>`) | Blade template (`@extends`, `@yield`, `{{ }}`) |
| **Auth** | `$_SESSION` manual + hardcode | Laravel Breeze + database |
| **Password** | Plain text | Bcrypt hash (`Hash::make()`) |
| **Logout** | `session_destroy()` manual | `Auth::guard('web')->logout()` |
| **CSRF** | Tidak ada | `@csrf` directive |
| **Remember Me** | `setcookie()` manual | Laravel Auth built-in |
| **Asset Path** | Relative (`css/style.css`) | `{{ asset('css/style.css') }}` |
| **User Data** | `$_SESSION['username']` | `Auth::user()->name` |

### Mapping File

| PHP Native | Laravel |
|-----------|---------|
| `login.php` | `resources/views/auth/login.blade.php` + `AuthenticatedSessionController.php` |
| `index.php` | `resources/views/dashboard.blade.php` + `DashboardController.php` |
| `logout.php` | `AuthenticatedSessionController@destroy` (POST route) |
| `css/style.css` | `public/css/style.css` |
| `js/script.js` | `public/js/script.js` |
| `assets/` | `public/assets/` |
| Hardcode `$valid_users` | `database/seeders/DatabaseSeeder.php` |

---

## Struktur Folder Laravel

```
tugaspertamarumah/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/                    # Controller autentikasi (Breeze)
│   │   │   ├── AuthenticatedSessionController.php  # Login/Logout
│   │   │   └── RegisteredUserController.php        # Register
│   │   └── DashboardController.php  # Dashboard utama
│   └── Models/
│       └── User.php                 # Model user
├── database/
│   ├── migrations/                  # Migrasi tabel
│   └── seeders/
│       └── DatabaseSeeder.php       # Seed 3 akun demo
├── resources/views/
│   ├── auth/
│   │   ├── login.blade.php          # Halaman login
│   │   └── register.blade.php       # Halaman register
│   ├── layouts/
│   │   ├── app.blade.php            # Layout utama (authenticated)
│   │   └── guest.blade.php          # Layout guest (login/register)
│   └── dashboard.blade.php          # Halaman dashboard
├── routes/
│   ├── web.php                      # Route utama
│   └── auth.php                     # Route autentikasi (Breeze)
├── public/
│   ├── assets/                      # Gambar console
│   ├── css/style.css                # CSS custom
│   └── js/script.js                 # JavaScript custom
└── _backup_native/                  # Backup file PHP Native asli
```

## Akun Demo

| Nama | Email | Password |
|------|-------|----------|
| admin | admin@quadraplay.com | admin123 |
| operator | operator@quadraplay.com | operator123 |
| user | user@quadraplay.com | user123 |

## Fitur (sama dengan versi PHP Native)
1. **Login/Logout** - Autentikasi menggunakan Laravel Breeze
2. **Dashboard** - Statistik penyewaan (Total PS, Disewa, Tersedia)
3. **Console Cards** - 3 card produk (PS3, PS4, PS5) dengan stok
4. **Form Penyewaan** - Input data penyewaan dengan validasi JavaScript
5. **Tabel Data** - Daftar penyewaan
6. **Wishlist Modal** - Pop-up daftar wishlist (sessionStorage)
7. **Dark/Light Mode** - Toggle tema (localStorage)
8. **Remember Me** - Mengingat sesi login

## Cara Menjalankan

```bash
# 1. Install dependencies
composer install
npm install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Migrasi dan seed database
php artisan migrate:fresh --seed

# 4. Build assets
npm run build

# 5. Jalankan server
php artisan serve
```

Buka browser: `http://localhost:8000`

## Teknologi
- Laravel 13 (Framework PHP)
- Laravel Breeze (Autentikasi)
- Blade Template Engine
- Bootstrap 5 (CDN)
- Bootstrap Icons (CDN)
- JavaScript (Vanilla JS)
- SQLite (Database)

## Author
Mahasiswa - Tugas Praktikum SIBW

© 2026 QuadraPlay
