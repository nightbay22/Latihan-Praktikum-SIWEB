<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login - QuadraPlay')</title>

    {{-- Bootstrap CSS (CDN) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    {{-- Navbar (versi guest - tanpa user dropdown) --}}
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
                        <a class="nav-link active" href="{{ route('login') }}">Login</a>
                    </li>
                </ul>
                <button id="btn-theme" class="btn btn-outline-light ms-2" title="Dark Mode">
                    <i class="bi bi-moon-fill"></i>
                </button>
            </div>
        </div>
    </nav>

    {{-- Header --}}
    <header class="bg-primary text-white py-5">
        <div class="container">
            <h1 class="mb-3"><i class="bi bi-joystick"></i> Sistem Manajemen QuadraPlay</h1>
            <p class="lead">Kelola penyewaan PlayStation dengan mudah dan efisien.</p>
        </div>
    </header>

    {{-- Konten Halaman (login form, register, dll) --}}
    @yield('content')

    {{-- Footer --}}
    <footer class="bg-dark text-white text-center py-3 mt-4">
        <div class="container">
            <p class="mb-0">&copy; 2026 QuadraPlay - Sistem Manajemen Penyewaan PlayStation</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Dark Mode Script (sama seperti di login.php PHP Native) --}}
    <script>
        const initTheme = () => {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme) {
                document.body.setAttribute('data-theme', savedTheme);
                updateThemeIcon(savedTheme);
            }
        };

        const toggleTheme = () => {
            const currentTheme = document.body.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.body.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        };

        const updateThemeIcon = (theme) => {
            const themeBtn = document.getElementById('btn-theme');
            const icon = themeBtn.querySelector('i');
            icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
            themeBtn.setAttribute('title', theme === 'dark' ? 'Light Mode' : 'Dark Mode');
        };

        document.addEventListener('DOMContentLoaded', () => {
            initTheme();
            document.getElementById('btn-theme')?.addEventListener('click', toggleTheme);
        });
    </script>
</body>
</html>
