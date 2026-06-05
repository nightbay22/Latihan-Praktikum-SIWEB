{{-- PRODUCT.BLADE.PHP - Menampilkan semua data Product dengan relasi Category dan Brand --}}
@extends('layouts.app')

@section('title', 'Daftar Produk - QuadraPlay')

@section('content')
    {{-- Header --}}
    <header class="bg-primary text-white py-4">
        <div class="container">
            <h1 class="mb-1"><i class="bi bi-box-seam"></i> Daftar Produk</h1>
            <p class="mb-0">Kelola semua produk PlayStation di QuadraPlay</p>
        </div>
    </header>

    {{-- Ringkasan Data --}}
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
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Brand</th>
                                    <th>Harga/Jam</th>
                                    <th>Stok</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $index => $product)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $product->nama_product }}</strong></td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $product->category->nama_category }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $product->brand->nama_brand }}
                                            </span>
                                        </td>
                                        <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                        <td>
                                            @if ($product->stok <= 2)
                                                <span class="text-danger fw-bold">{{ $product->stok }} unit</span>
                                            @else
                                                {{ $product->stok }} unit
                                            @endif
                                        </td>
                                        <td>{{ $product->deskripsi }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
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

    {{-- Tabel Kategori --}}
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
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Kategori</th>
                                        <th>Jumlah Produk</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $index => $category)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $category->nama_category }}</td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    {{ $category->products->count() }} produk
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Tabel Brand --}}
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="bi bi-award"></i> Data Brand</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <thead class="table-warning">
                                    <tr>
                                        <th>Brand ID</th>
                                        <th>Nama Brand</th>
                                        <th>Jumlah Produk</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($brands as $brand)
                                        <tr>
                                            <td>{{ $brand->brand_id }}</td>
                                            <td>{{ $brand->nama_brand }}</td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    {{ $brand->products->count() }} produk
                                                </span>
                                            </td>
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
