# Sistem Informasi Manajemen Gudang (Warehouse Management System)

> Aplikasi web untuk mengelola inventaris produk di gudang dengan sistem autentikasi dan CRUD lengkap.

**Dibuat oleh:** Muhamad Iqbal Putra Pamungkas (162023001)  
**Mata Kuliah:** Sistem Informasi Berbasis Web  
**Semester:** 6

---

## 📋 Daftar Isi
- [Fitur Utama](#fitur-utama)
- [Tech Stack](#tech-stack)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Penggunaan](#penggunaan)
- [Struktur Database](#struktur-database)
- [Struktur Folder](#struktur-folder)
- [Informasi Login](#informasi-login)
- [Troubleshooting](#troubleshooting)

---

## ✨ Fitur Utama

### 1. **Autentikasi Pengguna**
- Login dengan email dan password
- Keamanan password menggunakan Bcrypt hashing
- Session management
- Logout functionality

### 2. **Manajemen Produk (CRUD)**
- **Buat (Create):** Tambah produk baru ke dalam sistem
- **Baca (Read):** Lihat daftar semua produk di dashboard
- **Perbarui (Update):** Edit informasi produk yang sudah ada
- **Hapus (Delete):** Menghapus produk dari sistem

### 3. **Fitur Produk**
- Nama produk
- Kode produk (unik)
- Manajemen stok
- Harga produk
- Data timestamp (created_at, updated_at)

### 4. **Keamanan**
- Middleware autentikasi untuk melindungi rute
- CSRF token protection
- Password hashing dengan Bcrypt

---

## 🛠 Tech Stack

| Komponen | Teknologi | Versi |
|----------|-----------|-------|
| Framework | Laravel | 13.6.0 |
| PHP | PHP | 8.4.1 |
| Database | MySQL | - |
| Frontend | Blade Template | - |
| ORM | Eloquent | Built-in |

---

## 📥 Instalasi

### Prerequisites
- PHP 8.4 atau lebih tinggi
- Composer
- MySQL Server
- Node.js (opsional, untuk asset bundling)

### Step-by-Step Instalasi

1. **Clone atau buka folder project**
   ```bash
   cd UTS_162023001_MuhamadIqbalPutraPamungkas
   ```

2. **Install dependencies PHP**
   ```bash
   composer install
   ```

3. **Install dependencies Node**
   ```bash
   npm install
   ```

4. **Setup environment file**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Jalankan migrasi database dan seeding**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Start development server**
   ```bash
   php artisan serve
   ```

Server akan berjalan di `http://127.0.0.1:8000`

---

## ⚙️ Konfigurasi

### Database Configuration (.env)
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warehouse_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan dengan konfigurasi MySQL Anda.

### Aplikasi Configuration
```env
APP_NAME=Warehouse
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
```

---

## 🚀 Penggunaan

### Akses Aplikasi

1. **Buka browser** dan masuk ke `http://127.0.0.1:8000`
2. **Akan diarahkan ke halaman login**
3. **Masuk dengan kredensial default** (lihat [Informasi Login](#informasi-login))
4. **Akses dashboard** untuk mengelola produk

### Alur Penggunaan

```
Login → Dashboard (Lihat Produk) → CRUD Produk → Logout
```

#### Dashboard
- Menampilkan tabel semua produk
- Tombol untuk Create, Edit, Delete produk
- Informasi: Nama Produk, Kode, Stok, Harga

#### Menambah Produk
1. Klik tombol "Tambah Produk"
2. Isi form: Nama, Kode, Stok, Harga
3. Submit form
4. Produk akan ditambahkan ke database

#### Mengedit Produk
1. Klik tombol "Edit" pada produk yang ingin diubah
2. Update informasi produk
3. Submit form
4. Perubahan akan disimpan

#### Menghapus Produk
1. Klik tombol "Hapus" pada produk
2. Konfirmasi penghapusan
3. Produk akan dihapus dari sistem

---

## 🗄️ Struktur Database

### Tabel: users
```sql
CREATE TABLE users (
  id BIGINT PRIMARY KEY,
  name VARCHAR(255),
  email VARCHAR(255) UNIQUE,
  password VARCHAR(255) [Bcrypt Hashed],
  email_verified_at TIMESTAMP,
  remember_token VARCHAR(100),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
)
```

### Tabel: products
```sql
CREATE TABLE products (
  id BIGINT PRIMARY KEY,
  user_id BIGINT (FK to users),
  nama_produk VARCHAR(255),
  kode_produk VARCHAR(255) UNIQUE,
  stok INTEGER,
  harga BIGINT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
)
```

### Relasi
- **User → Products:** One-to-Many
  - Satu user dapat memiliki banyak produk
  - Ketika user dihapus, produknya juga terhapus (cascade delete)

---

## 📁 Struktur Folder

```
UTS_162023001_MuhamadIqbalPutraPamungkas/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php       # Login/Logout logic
│   │       └── ProductsController.php   # CRUD Products
│   └── Models/
│       ├── User.php                     # User model
│       └── Product.php                  # Product model
├── database/
│   ├── migrations/                      # Database schema migrations
│   │   ├── *_create_users_table.php
│   │   └── *_create_products_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php           # Main seeder
│       └── UserSeeder.php               # Seed initial user
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php          # Login page
│       ├── layouts/
│       │   └── app.blade.php            # Master layout
│       ├── Dashboard.blade.php          # Products list page
│       └── welcome.blade.php
├── routes/
│   └── web.php                          # Route definitions
├── config/                              # Configuration files
├── storage/                             # File storage
├── tests/                               # Test files
├── public/                              # Public assets
└── composer.json                        # PHP dependencies
```

---

## 🔐 Informasi Login

### Akun Default (dari seeding)
```
Email:    admin@warehouse.com
Password: password123
```

### Catatan Keamanan
- ⚠️ **Ubah password default** sebelum production
- Password disimpan dengan Bcrypt hashing untuk keamanan
- Jangan share kredensial dengan orang yang tidak perlu akses

---

## 🐛 Troubleshooting

### Error: "This password does not use the Bcrypt algorithm"
**Solusi:** Jalankan migrasi ulang
```bash
php artisan migrate:fresh --seed
```

### Error: "Target class [DatabaseSeeder] does not exist"
**Solusi:** Pastikan DatabaseSeeder.php menggunakan namespace yang benar
```php
namespace Database\Seeders;
```

### Database Connection Error
**Solusi:** 
1. Periksa konfigurasi .env
2. Pastikan MySQL service berjalan
3. Buat database baru jika belum ada

### Permission Denied on storage/logs
**Solusi:**
```bash
chmod -R 775 storage/
```

---

## 📝 Catatan Pengembang

### Routes Summary
```
GET    /login              → Show login form
POST   /login              → Process login
POST   /logout             → Process logout
GET    /                   → Dashboard (protected)
GET    /products           → List products (protected)
GET    /products/create    → Create form (protected)
POST   /products           → Store product (protected)
GET    /products/{id}/edit → Edit form (protected)
PUT    /products/{id}      → Update product (protected)
DELETE /products/{id}      → Delete product (protected)
```

### Middleware
- `auth` - Memastikan user sudah login sebelum akses resource tertentu
- `web` - Standard Laravel web middleware

---

## 📚 Resources Tambahan

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Eloquent ORM](https://laravel.com/docs/eloquent)
- [Laravel Routing](https://laravel.com/docs/routing)

