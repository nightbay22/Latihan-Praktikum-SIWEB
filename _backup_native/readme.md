# QuadraPlay - Sistem Manajemen Penyewaan PlayStation

## Deskripsi
Website sistem manajemen penyewaan PlayStation interaktif dengan fitur JavaScript dan PHP untuk tugas praktikum Sistem Informasi Berbasis Web.

**Study Case:** Sistem Penyewaan PlayStation (PS Rental)

---

## Tugas Akhir 3 - Sistem Autentikasi PHP (Session & Cookies)

### Deskripsi Tugas
Melanjutkan study case dari Tugas Akhir 2 dengan mengubah website menjadi dinamis menggunakan PHP serta menambahkan sistem autentikasi berbasis Session dan Cookies.

### Fitur yang Diimplementasikan

#### 1. Sistem Login Menggunakan Session (`login.php`)
- Form login dengan field username dan password
- Validasi login (hardcode - 3 akun tersedia)
- Menyimpan status login menggunakan `$_SESSION`
- Redirect ke halaman utama setelah login berhasil
- Menolak akses ke `index.php` jika belum login (redirect ke `login.php`)
- **BONUS:** Menggunakan Bootstrap Alert untuk error (bukan JavaScript alert)

#### 2. Logout (`logout.php`)
- Tombol logout tersedia di navbar (dropdown menu)
- Menghapus semua data session
- Menghancurkan session dengan `session_destroy()`
- Redirect ke halaman login

#### 3. Remember Me Menggunakan Cookies
- Checkbox "Remember Me" di form login
- Jika dicentang, username disimpan dalam cookies (30 hari)
- Saat membuka halaman login kembali, field username otomatis terisi
- Implementasi menggunakan `setcookie()` dan `$_COOKIE`

### Akun Demo (Hardcode)
| Username | Password |
|----------|----------|
| admin | admin123 |
| operator | operator123 |
| user | user123 |

### File PHP yang Ditambahkan
- `login.php` - Halaman login dengan autentikasi
- `logout.php` - Script untuk logout
- `index.php` - Halaman utama (protected, perlu login)

---

## Struktur Folder
```
tugaspertamarumah/
├── index.html      # Halaman utama (versi HTML lama)
├── index.php       # Halaman utama (versi PHP dengan proteksi)
├── login.php       # Halaman login
├── logout.php      # Script logout
├── readme.md       # Dokumentasi
├── css/
│   └── style.css   # CSS eksternal
├── js/
│   └── script.js   # JavaScript eksternal
└── assets/         # Folder untuk gambar produk

## Teknologi
- HTML5
- CSS3 (file eksternal)
- JavaScript (Vanilla JS)
- Bootstrap 5 (CDN)
- Bootstrap Icons (CDN)

## Fitur
1. **Navbar** - Menu navigasi dengan tombol Dark Mode dan Wishlist
2. **Hero Section** - Judul dan deskripsi sistem
3. **Statistik** - 3 card dinamis (Total PS, Sedang Disewa, Tersedia)
4. **Console Cards** - 3 card produk dengan stok dan aksi
5. **Form Input** - 4 field dengan validasi
6. **Tabel Data** - Daftar penyewaan dinamis
7. **Wishlist Modal** - Pop-up daftar wishlist
8. **Footer** - Copyright

---

## Fungsi-Fungsi JavaScript

### 1. Pengelolaan Tema (Dark/Light Mode)

#### `initTheme()`
- **Deskripsi**: Menginisialisasi tema saat halaman dimuat
- **Cara Kerja**: Membaca nilai tema dari `localStorage` dan menerapkannya ke body
- **Storage**: `localStorage` (persisten, tidak hilang saat refresh)

#### `toggleTheme()`
- **Deskripsi**: Mengubah tema antara dark dan light mode
- **Cara Kerja**: 
  1. Membaca tema saat ini dari attribute `data-theme`
  2. Toggle nilai tema (dark ↔ light)
  3. Menyimpan ke `localStorage`
  4. Memanggil `updateThemeIcon()` untuk update icon

#### `updateThemeIcon(theme)`
- **Deskripsi**: Memperbarui icon tombol tema
- **Parameter**: `theme` (string) - 'dark' atau 'light'
- **Cara Kerja**: Mengubah class icon Bootstrap (`bi-sun-fill` / `bi-moon-fill`)

---

### 2. Pengelolaan Stok Console

#### `sewaConsole(tipe)`
- **Deskripsi**: Memproses penyewaan console dan mengurangi stok
- **Parameter**: `tipe` (string) - Tipe console ('ps3', 'ps4', 'ps5')
- **Cara Kerja**:
  1. Validasi ketersediaan stok
  2. Mengurangi nilai `stokConsole[tipe].stok`
  3. Update tampilan stok via `updateStokDisplay()`
  4. Update statistik dashboard via `updateStatistik()`
  5. Menampilkan alert konfirmasi

#### `updateStokDisplay(tipe)`
- **Deskripsi**: Memperbarui tampilan angka stok pada card
- **Parameter**: `tipe` (string) - Tipe console
- **Cara Kerja**:
  1. Update text content element stok
  2. Tambah class `text-danger` jika stok ≤ 2
  3. Disable tombol sewa jika stok = 0

#### `updateStatistik()`
- **Deskripsi**: Memperbarui angka statistik di dashboard
- **Cara Kerja**: Menghitung total stok tersedia dan disewa, lalu update elemen DOM

---

### 3. Pengelolaan Wishlist/Keranjang

#### `tambahKeWishlist(tipe)`
- **Deskripsi**: Menambahkan item ke wishlist
- **Parameter**: `tipe` (string) - Tipe console
- **Storage**: `sessionStorage` (hilang saat browser ditutup)
- **Cara Kerja**:
  1. Ambil array wishlist dari `sessionStorage`
  2. Cek apakah item sudah ada (jika ya, tambah jumlah)
  3. Jika belum, push item baru ke array
  4. Simpan kembali ke `sessionStorage`
  5. Update badge via `updateWishlistBadge()`

#### `hapusDariWishlist(tipe)`
- **Deskripsi**: Menghapus item spesifik dari wishlist (BONUS)
- **Parameter**: `tipe` (string) - Tipe console yang akan dihapus
- **Cara Kerja**:
  1. Filter array untuk menghapus item dengan tipe tertentu
  2. Simpan kembali ke `sessionStorage`
  3. Update badge dan render ulang modal

#### `updateWishlistBadge()`
- **Deskripsi**: Memperbarui angka badge wishlist di navbar
- **Cara Kerja**:
  1. Hitung total item dari `sessionStorage`
  2. Update text content badge
  3. Sembunyikan badge jika wishlist kosong

#### `renderWishlistModal()`
- **Deskripsi**: Render isi modal wishlist secara dinamis
- **Cara Kerja**:
  1. Ambil data dari `sessionStorage`
  2. Buat elemen DOM untuk setiap item (tanpa innerHTML concatenation panjang)
  3. Hitung dan tampilkan total harga
  4. Tambah tombol hapus untuk setiap item

---

### 4. Validasi dan Submit Form

#### `handleFormSubmit(event)`
- **Deskripsi**: Menangani submit form penyewaan dengan validasi
- **Parameter**: `event` (Event) - Event submit form
- **Cara Kerja**:
  1. `event.preventDefault()` untuk mencegah reload
  2. Ambil nilai dari semua field
  3. Validasi: field tidak kosong, nama min 3 karakter, durasi min 1 jam, tanggal tidak di masa lalu
  4. Proses penyewaan jika valid
  5. Tambah data ke tabel via `tambahKeTable()`
  6. Reset form

#### `tambahKeTable(nama, tipe, durasi)`
- **Deskripsi**: Menambahkan baris baru ke tabel penyewaan
- **Parameter**: 
  - `nama` (string) - Nama pelanggan
  - `tipe` (string) - Tipe console
  - `durasi` (number) - Durasi sewa dalam jam
- **Cara Kerja**: Membuat elemen `<tr>` baru dan append ke `<tbody>`

---

## Cara Menjalankan

### Versi PHP (Tugas Akhir 3)
1. Pastikan PHP terinstall di komputer (atau gunakan XAMPP/WAMP/Laragon)
2. Jalankan PHP built-in server:
   ```bash
   cd tugaspertamarumah
   php -S localhost:8000
   ```
3. Buka browser dan akses `http://localhost:8000/login.php`
4. Login dengan salah satu akun demo
5. Setelah login, akan redirect ke `index.php`

### Versi HTML (Tugas Akhir 2)
1. Buka file `index.html` di browser
2. Pastikan koneksi internet aktif (untuk Bootstrap CDN)

## Fitur Bonus yang Diimplementasikan

### Tugas Akhir 3
- Error login menggunakan Bootstrap Alert (bukan JavaScript alert)
- Tampilan login page yang menarik
- Dropdown user di navbar dengan info waktu login
- Proteksi session yang lengkap

### Tugas Akhir 2
- Hapus item spesifik dari Modal Wishlist
- Struktur kode JS rapi dengan comment penjelasan
- Fungsi terpisah dan tidak menumpuk

## Author
Mahasiswa - Tugas Praktikum SIBW

© 2026 QuadraPlay
