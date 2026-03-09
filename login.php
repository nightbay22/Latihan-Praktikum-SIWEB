<?php
// LOGIN.PHP - Halaman Login QuadraPlay dengan Session & Cookies

session_start();

// Redirect jika sudah login
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: index.php');
    exit;
}

// Data user hardcode
$valid_users = [
    'admin' => 'admin123',
    'operator' => 'operator123',
    'user' => 'user123'
];

$error_message = '';
$username_cookie = isset($_COOKIE['remember_username']) ? $_COOKIE['remember_username'] : '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if (empty($username) || empty($password)) {
        $error_message = 'Username dan password harus diisi!';
    } elseif (!isset($valid_users[$username])) {
        $error_message = 'Username tidak ditemukan!';
    } elseif ($valid_users[$username] !== $password) {
        $error_message = 'Password salah!';
    } else {
        // Login berhasil - simpan session
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = time();

        // Set/hapus cookie Remember Me
        if ($remember) {
            setcookie('remember_username', $username, time() + (30 * 24 * 60 * 60), '/');
        } else {
            setcookie('remember_username', '', time() - 3600, '/');
        }

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - QuadraPlay</title>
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
                        <a class="nav-link active" href="login.php">Login</a>
                    </li>
                </ul>
                <button id="btn-theme" class="btn btn-outline-light ms-2" title="Dark Mode">
                    <i class="bi bi-moon-fill"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="bg-primary text-white py-5">
        <div class="container">
            <h1 class="mb-3"><i class="bi bi-joystick"></i> Sistem Manajemen QuadraPlay</h1>
            <p class="lead">Kelola penyewaan PlayStation dengan mudah dan efisien.</p>
        </div>
    </header>

    <!-- Form Login -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-box-arrow-in-right"></i> Login ke QuadraPlay</h5>
                        </div>
                        <div class="card-body p-4">
                            <?php if (!empty($error_message)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    <?= htmlspecialchars($error_message) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="username" class="form-label">
                                        <i class="bi bi-person"></i> Username
                                    </label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           placeholder="Masukkan username" value="<?= htmlspecialchars($username_cookie) ?>" required autofocus>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        <i class="bi bi-lock"></i> Password
                                    </label>
                                    <input type="password" class="form-control" id="password" name="password" 
                                           placeholder="Masukkan password" required>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember" name="remember"
                                               <?= !empty($username_cookie) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="remember">
                                            <i class="bi bi-bookmark-check"></i> Remember Me
                                        </label>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-box-arrow-in-right"></i> Login
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-4">
        <div class="container">
            <p class="mb-0">&copy; 2026 QuadraPlay - Sistem Manajemen Penyewaan PlayStation</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Dark Mode Script -->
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
