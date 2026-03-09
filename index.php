<?php
// INDEX.PHP - Halaman Utama QuadraPlay (Protected Page)

session_start();

// Cek login - redirect jika belum login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'] ?? 'User';
$login_time = $_SESSION['login_time'] ?? time();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuadraPlay - Sistem Manajemen Penyewaan PlayStation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-controller"></i> QuadraPlay
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#console-cards">Console</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#form-sewa">Kelola Sewa</a>
                    </li>
                </ul>
                
                <!-- Tombol Wishlist dengan Badge -->
                <button class="btn btn-outline-light ms-3 position-relative" data-bs-toggle="modal" data-bs-target="#wishlistModal" title="Wishlist">
                    <i class="bi bi-heart-fill"></i>
                    <span id="wishlist-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none;">
                        0
                    </span>
                </button>
                
                <!-- Tombol Dark/Light Mode -->
                <button id="btn-theme" class="btn btn-outline-light ms-2" title="Dark Mode">
                    <i class="bi bi-moon-fill"></i>
                </button>
                
                <!-- User Dropdown -->
                <div class="dropdown ms-3">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($username) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <span class="dropdown-item-text">
                                <small class="text-muted">Login: <?= date('H:i', $login_time) ?></small>
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <!-- Tombol Logout -->
                            <a class="dropdown-item text-danger" href="logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-primary text-white py-5">
        <div class="container">
            <h1 class="mb-3"><i class="bi bi-joystick"></i> Sistem Manajemen QuadraPlay</h1>
            <p class="lead">Kelola penyewaan PlayStation dengan mudah dan efisien.</p>
            <p class="mb-0">
                <i class="bi bi-person-check"></i> Selamat datang, <strong><?= htmlspecialchars($username) ?></strong>!
            </p>
        </div>
    </header>

    <!-- SECTION STATISTIK: 3 Card menggunakan grid Bootstrap -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Dashboard Statistik</h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body py-4">
                            <i class="bi bi-display text-primary fs-1"></i>
                            <h3 class="mt-3 fw-bold" id="stat-total">12</h3>
                            <p class="text-muted mb-0">Total Unit PS</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body py-4">
                            <i class="bi bi-hourglass-split text-warning fs-1"></i>
                            <h3 class="mt-3 fw-bold" id="stat-disewa">0</h3>
                            <p class="text-muted mb-0">Sedang Disewa</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body py-4">
                            <i class="bi bi-check-circle text-success fs-1"></i>
                            <h3 class="mt-3 fw-bold" id="stat-tersedia">12</h3>
                            <p class="text-muted mb-0">PS Tersedia</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION CONSOLE CARDS: Card produk dengan stok dan aksi -->
    <section id="console-cards" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Pilih Console</h2>
            <p class="text-center text-muted mb-5">Pilih console PlayStation yang ingin disewa</p>

            <div class="row g-4">
                <!-- Card PlayStation 3 -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm console-card">
                        <img src="assets/ps3.webp" class="card-img-top" alt="PlayStation 3">
                        <div class="card-body text-center p-4">
                            <h4 class="card-title">PlayStation 3</h4>
                            <p class="card-text text-muted">Console klasik dengan library game legendaris</p>
                            <div class="price mb-2">
                                <span class="fs-4 fw-bold text-primary">Rp 10.000</span>
                                <small class="text-muted">/jam</small>
                            </div>
                            <div class="stock mb-3">
                                <span class="badge bg-info fs-6">
                                    <i class="bi bi-box"></i> Stok: <span id="stok-ps3">4</span> unit
                                </span>
                            </div>
                            <div class="d-grid gap-2">
                                <button id="btn-sewa-ps3" class="btn btn-primary" data-action="sewa" data-tipe="ps3">
                                    <i class="bi bi-play-circle"></i> Sewa Sekarang
                                </button>
                                <button class="btn btn-outline-danger" data-action="wishlist" data-tipe="ps3">
                                    <i class="bi bi-heart"></i> Tambah ke Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card PlayStation 4 -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm console-card">
                        <img src="assets/ps4.jpg" class="card-img-top" alt="PlayStation 4">
                        <div class="card-body text-center p-4">
                            <h4 class="card-title">PlayStation 4</h4>
                            <p class="card-text text-muted">Console populer dengan game-game terbaik</p>
                            <div class="price mb-2">
                                <span class="fs-4 fw-bold text-primary">Rp 15.000</span>
                                <small class="text-muted">/jam</small>
                            </div>
                            <div class="stock mb-3">
                                <span class="badge bg-info fs-6">
                                    <i class="bi bi-box"></i> Stok: <span id="stok-ps4">5</span> unit
                                </span>
                            </div>
                            <div class="d-grid gap-2">
                                <button id="btn-sewa-ps4" class="btn btn-primary" data-action="sewa" data-tipe="ps4">
                                    <i class="bi bi-play-circle"></i> Sewa Sekarang
                                </button>
                                <button class="btn btn-outline-danger" data-action="wishlist" data-tipe="ps4">
                                    <i class="bi bi-heart"></i> Tambah ke Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card PlayStation 5 -->
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm console-card">
                        <img src="assets/ps5.webp" class="card-img-top" alt="PlayStation 5">
                        <div class="card-body text-center p-4">
                            <h4 class="card-title">PlayStation 5</h4>
                            <p class="card-text text-muted">Next-gen console dengan performa terbaik</p>
                            <div class="price mb-2">
                                <span class="fs-4 fw-bold text-primary">Rp 25.000</span>
                                <small class="text-muted">/jam</small>
                            </div>
                            <div class="stock mb-3">
                                <span class="badge bg-info fs-6">
                                    <i class="bi bi-box"></i> Stok: <span id="stok-ps5">3</span> unit
                                </span>
                            </div>
                            <div class="d-grid gap-2">
                                <button id="btn-sewa-ps5" class="btn btn-primary" data-action="sewa" data-tipe="ps5">
                                    <i class="bi bi-play-circle"></i> Sewa Sekarang
                                </button>
                                <button class="btn btn-outline-danger" data-action="wishlist" data-tipe="ps5">
                                    <i class="bi bi-heart"></i> Tambah ke Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION FORM: Form input penyewaan dengan 4 field -->
    <section id="form-sewa" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-clipboard-plus"></i> Form Input Penyewaan</h5>
                        </div>
                        <div class="card-body p-4">
                            <form id="form-penyewaan">
                                <div class="mb-3">
                                    <label for="nama" class="form-label"><i class="bi bi-person"></i> Nama Pelanggan</label>
                                    <input type="text" class="form-control" id="nama" placeholder="Masukkan nama" required>
                                </div>

                                <div class="mb-3">
                                    <label for="tipe" class="form-label"><i class="bi bi-controller"></i> Tipe Console</label>
                                    <select class="form-select" id="tipe" required>
                                        <option selected disabled>Pilih Tipe</option>
                                        <option value="ps3">PlayStation 3</option>
                                        <option value="ps4">PlayStation 4</option>
                                        <option value="ps5">PlayStation 5</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="durasi" class="form-label"><i class="bi bi-clock"></i> Durasi Sewa (Jam)</label>
                                    <input type="number" class="form-control" id="durasi" placeholder="Contoh: 2" min="1" required>
                                </div>

                                <div class="mb-3">
                                    <label for="tanggal" class="form-label"><i class="bi bi-calendar"></i> Tanggal Sewa</label>
                                    <input type="date" class="form-control" id="tanggal" required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-save"></i> Simpan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION TABEL: Daftar penyewaan aktif -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Daftar Penyewaan</h2>
            
            <div class="table-responsive shadow-sm">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Tipe</th>
                            <th>Durasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Ahmad</td>
                            <td>PS5</td>
                            <td>3 Jam</td>
                            <td><span class="badge bg-warning">Disewa</span></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Budi</td>
                            <td>PS4</td>
                            <td>2 Jam</td>
                            <td><span class="badge bg-warning">Disewa</span></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Citra</td>
                            <td>PS4</td>
                            <td>4 Jam</td>
                            <td><span class="badge bg-success">Selesai</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- MODAL WISHLIST: Pop-up untuk menampilkan daftar wishlist -->
    <div class="modal fade" id="wishlistModal" tabindex="-1" aria-labelledby="wishlistModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="wishlistModalLabel">
                        <i class="bi bi-heart-fill"></i> Wishlist Saya
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" id="wishlist-content">
                    <!-- Konten wishlist akan di-render oleh JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary">
                        <i class="bi bi-cart-check"></i> Proses Sewa
                    </button>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-4">
        <div class="container">
            <p class="mb-0">&copy; 2026 QuadraPlay - Sistem Manajemen Penyewaan PlayStation</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- JavaScript Eksternal -->
    <script src="js/script.js"></script>
</body>
</html>
