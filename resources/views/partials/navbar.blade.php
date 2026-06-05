{{-- PARTIALS/NAVBAR.BLADE.PHP - Navbar partial untuk digunakan di layout --}}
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
                @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Produk</a>
                </li>
                @endauth
            </ul>

            @auth
            {{-- Tombol Wishlist --}}
            <button class="btn btn-outline-light ms-3 position-relative" data-bs-toggle="modal" data-bs-target="#wishlistModal" title="Wishlist">
                <i class="bi bi-heart-fill"></i>
                <span id="wishlist-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none;">0</span>
            </button>
            @endauth

            {{-- Tombol Dark/Light Mode --}}
            <button id="btn-theme" class="btn btn-outline-light ms-2" title="Dark Mode">
                <i class="bi bi-moon-fill"></i>
            </button>

            {{-- User Dropdown --}}
            @auth
            <div class="dropdown ms-3">
                <button class="btn btn-outline-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                    @if(Auth::user()->role === 'admin')
                        <span class="badge bg-danger ms-1">Admin</span>
                    @endif
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <span class="dropdown-item-text">
                            <small class="text-muted">Role: {{ ucfirst(Auth::user()->role) }}</small>
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            @else
            <a class="btn btn-outline-light ms-3" href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>
</nav>
