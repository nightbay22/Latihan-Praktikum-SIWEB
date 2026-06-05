<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'QuadraPlay - Sistem Manajemen Penyewaan PlayStation')</title>

    {{-- Bootstrap CSS (CDN) - sama seperti versi PHP Native --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Custom CSS (dipindahkan dari css/style.css ke public/css/style.css) --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>
<body>

    {{-- Navbar - menggunakan Auth::user() sebagai pengganti $_SESSION --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-controller"></i> QuadraPlay
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#console-cards">Console</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products') }}">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#form-sewa">Kelola Sewa</a>
                    </li>
                </ul>

                {{-- Tombol Wishlist dengan Badge --}}
                <button class="btn btn-outline-light ms-3 position-relative" data-bs-toggle="modal" data-bs-target="#wishlistModal" title="Wishlist">
                    <i class="bi bi-heart-fill"></i>
                    <span id="wishlist-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none;">
                        0
                    </span>
                </button>

                {{-- Tombol Dark/Light Mode --}}
                <button id="btn-theme" class="btn btn-outline-light ms-2" title="Dark Mode">
                    <i class="bi bi-moon-fill"></i>
                </button>

                {{-- User Dropdown - menggantikan PHP echo $_SESSION['username'] --}}
                @auth
                <div class="dropdown ms-3">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <span class="dropdown-item-text">
                                <small class="text-muted">Login: {{ now()->format('H:i') }}</small>
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            {{-- Logout menggunakan POST form (menggantikan link ke logout.php) --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Konten Halaman --}}
    @yield('content')

    {{-- Footer --}}
    <footer class="bg-dark text-white text-center py-3 mt-4">
        <div class="container">
            <p class="mb-0">&copy; 2026 QuadraPlay - Sistem Manajemen Penyewaan PlayStation</p>
        </div>
    </footer>

    {{-- Bootstrap JS (CDN) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- JavaScript Eksternal (dipindahkan dari js/script.js ke public/js/script.js) --}}
    <script src="{{ asset('js/script.js') }}"></script>

    @stack('scripts')
</body>
</html>
