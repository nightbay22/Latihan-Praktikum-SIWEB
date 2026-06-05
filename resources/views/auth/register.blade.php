{{-- REGISTER.BLADE.PHP - Halaman Register (fitur tambahan Laravel) --}}
@extends('layouts.guest')

@section('title', 'Register - QuadraPlay')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-person-plus"></i> Register QuadraPlay</h5>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                @foreach ($errors->all() as $error)
                                    {{ $error }}<br>
                                @endforeach
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label"><i class="bi bi-person"></i> Nama</label>
                                <input type="text" class="form-control" id="name" name="name"
                                       placeholder="Masukkan nama" value="{{ old('name') }}" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label"><i class="bi bi-envelope"></i> Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       placeholder="Masukkan email" value="{{ old('email') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label"><i class="bi bi-lock"></i> Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Masukkan password" required>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label"><i class="bi bi-lock-fill"></i> Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                                       placeholder="Ulangi password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-person-plus"></i> Register
                            </button>
                        </form>

                        <div class="mt-3 text-center">
                            <small class="text-muted">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
