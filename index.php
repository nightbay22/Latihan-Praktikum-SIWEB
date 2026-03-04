<?php
session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Sewa PlayStation</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">SEWA PLAYSTATION</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <button class="btn btn-outline-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#wishlistModal" onclick="tampilkanwishlist()">
        Wishlist (<span id="wishlist-count">0</span>)
      </button>
      <button id="btn-theme" class="btn btn-outline-light btn-sm me-2">Mode Gelap</button>
      <?php if(isset($_SESSION['username'])): ?>
        <span class="navbar-text text-light me-2">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a href="controller/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-outline-success btn-sm">Login</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Carousel -->
<div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="PlayStation5.jpg" class="d-block w-100" alt="PlayStation 5">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
        <h5>PlayStation 5</h5>
        <p>Rasakan pengalaman gaming generasi terbaru dengan PS5.</p>
      </div>
    </div>
  </div>
</div>

<!-- Statistik -->
<div class="container my-5">
  <div class="row text-center shadow-sm">
    <div class="col-md-4 mb-3">
      <div class="p-4 text-white" style="background-color: #00AC9F;">
        <h1>4</h1>
        <p>Produk</p>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="p-4 text-white" style="background-color: #00AC9F;">
        <h1>4</h1>
        <p>Kategori</p>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="p-4 text-white" style="background-color: #00AC9F;">
        <h1>17</h1>
        <p>Tersewa</p>
      </div>
    </div>
  </div>
</div>

<!-- Daftar PlayStation -->
<div class="container mb-5">
  <h3 class="mb-4">Daftar PlayStation</h3>
  <div class="row" id="container-barang">
    
    <!-- PlayStation Portal -->
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="ps portal.jpg" class="card-img-top" alt="PlayStation Portal">
        <div class="card-body">
          <h5 class="card-title">PlayStation Portal</h5>
          <p class="card-text harga-text">Harga Sewa: Rp 50.000/jam</p>
          <p class="card-text stok-text">Tersedia: 3 unit</p>
          <div class="d-flex justify-content-between">
            <button class="btn btn-primary btn-detail w-50 me-2">Sewa</button>
            <button class="btn btn-outline-danger btn-wishlist w-50">Wishlist</button>
          </div>
        </div>
      </div>
    </div>

    <!-- PlayStation 5 -->
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="ps 5.webp" class="card-img-top" alt="PlayStation 5">
        <div class="card-body">
          <h5 class="card-title">PlayStation 5</h5>
          <p class="card-text harga-text">Harga Sewa: Rp 35.000/jam</p>
          <p class="card-text stok-text">Tersedia: 5 unit</p>
          <div class="d-flex justify-content-between">
            <button class="btn btn-primary btn-detail w-50 me-2">Sewa</button>
            <button class="btn btn-outline-danger btn-wishlist w-50">Wishlist</button>
          </div>
        </div>
      </div>
    </div>

    <!-- PlayStation 4 -->
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="ps4.jpg" class="card-img-top" alt="PlayStation 4">
        <div class="card-body">
          <h5 class="card-title">PlayStation 4</h5>
          <p class="card-text harga-text">Harga Sewa: Rp 25.000/jam</p>
          <p class="card-text stok-text">Tersedia: 8 unit</p>
          <div class="d-flex justify-content-between">
            <button class="btn btn-primary btn-detail w-50 me-2">Sewa</button>
            <button class="btn btn-outline-danger btn-wishlist w-50">Wishlist</button>
          </div>
        </div>
      </div>
    </div>

    <!-- PlayStation 3 -->
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <img src="ps3.webp" class="card-img-top" alt="PlayStation 3">
        <div class="card-body">
          <h5 class="card-title">PlayStation 3</h5>
          <p class="card-text harga-text">Harga Sewa: Rp 15.000/jam</p>
          <p class="card-text stok-text">Tersedia: 4 unit</p>
          <div class="d-flex justify-content-between">
            <button class="btn btn-primary btn-detail w-50 me-2">Sewa</button>
            <button class="btn btn-outline-danger btn-wishlist w-50">Wishlist</button>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Wishlist Modal -->
<div class="modal fade" id="wishlistModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Daftar Wishlist Saya</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul class="list-group" id="daftar-wishlist"></ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-danger" onclick="hapuswishlist()">Kosongkan</button>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
  <p class="mb-0">
    © 162023001 - Muhamad Iqbal Putra P | Sewa PlayStation
  </p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</body>
</html>
