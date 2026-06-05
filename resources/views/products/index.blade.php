{{-- PRODUCTS/INDEX.BLADE.PHP - Menampilkan semua produk (CRUD: Read) --}}
@extends('layouts.main')

@section('title', 'Daftar Produk - QuadraPlay')

@section('content')
    <header class="bg-primary text-white py-4">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-1"><i class="bi bi-box-seam"></i> Daftar Produk</h1>
                <p class="mb-0">Kelola semua produk PlayStation di QuadraPlay</p>
            </div>
            {{-- Tombol Tambah Produk (hanya admin) --}}
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('products.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle"></i> Tambah Produk
            </a>
            @endif
        </div>
    </header>

    {{-- Ringkasan --}}
    <section class="py-4">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body py-3">
                            <i class="bi bi-box-seam text-primary fs-2"></i>
                            <h4 class="mt-2 fw-bold">{{ $products->count() }}</h4>
                            <p class="text-muted mb-0">Total Produk</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body py-3">
                            <i class="bi bi-tags text-success fs-2"></i>
                            <h4 class="mt-2 fw-bold">{{ $categories->count() }}</h4>
                            <p class="text-muted mb-0">Total Kategori</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center shadow-sm">
                        <div class="card-body py-3">
                            <i class="bi bi-award text-warning fs-2"></i>
                            <h4 class="mt-2 fw-bold">{{ $brands->count() }}</h4>
                            <p class="text-muted mb-0">Total Brand</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Tabel Produk --}}
    <section class="py-4">
        <div class="container">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-table"></i> Data Produk</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Brand</th>
                                    <th>Harga/Jam</th>
                                    <th>Stok</th>
                                    <th>Deskripsi</th>
                                    @if(Auth::user()->role === 'admin')
                                    <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $index => $product)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if($product->gambar)
                                            <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_product }}" style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                                        @else
                                            <span class="text-muted"><i class="bi bi-image fs-4"></i></span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $product->nama_product }}</strong></td>
                                    <td><span class="badge bg-info">{{ $product->category->nama_category }}</span></td>
                                    <td><span class="badge bg-secondary">{{ $product->brand->nama_brand }}</span></td>
                                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                    <td>
                                        @if($product->stok <= 2)
                                            <span class="text-danger fw-bold">{{ $product->stok }} unit</span>
                                        @else
                                            {{ $product->stok }} unit
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($product->deskripsi, 40) }}</td>
                                    @if(Auth::user()->role === 'admin')
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-1"></i>
                                        <p class="mt-2">Belum ada data produk.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Tabel Kategori & Brand --}}
    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-tags"></i> Data Kategori</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <thead class="table-success">
                                    <tr><th>No</th><th>Nama Kategori</th><th>Jumlah Produk</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $i => $cat)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $cat->nama_category }}</td>
                                        <td><span class="badge bg-primary">{{ $cat->products_count }} produk</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="bi bi-award"></i> Data Brand</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <thead class="table-warning">
                                    <tr><th>Brand ID</th><th>Nama Brand</th><th>Jumlah Produk</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($brands as $brand)
                                    <tr>
                                        <td>{{ $brand->brand_id }}</td>
                                        <td>{{ $brand->nama_brand }}</td>
                                        <td><span class="badge bg-primary">{{ $brand->products_count }} produk</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
