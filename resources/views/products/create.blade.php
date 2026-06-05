{{-- PRODUCTS/CREATE.BLADE.PHP - Form Tambah Produk (CRUD: Create) --}}
@extends('layouts.main')

@section('title', 'Tambah Produk - QuadraPlay')

@section('content')
    <header class="bg-primary text-white py-4">
        <div class="container">
            <h1 class="mb-1"><i class="bi bi-plus-circle"></i> Tambah Produk Baru</h1>
            <p class="mb-0">Isi form di bawah untuk menambahkan produk baru</p>
        </div>
    </header>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-clipboard-plus"></i> Form Tambah Produk</h5>
                        </div>
                        <div class="card-body p-4">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label for="nama_product" class="form-label"><i class="bi bi-box"></i> Nama Produk</label>
                                    <input type="text" class="form-control" id="nama_product" name="nama_product" value="{{ old('nama_product') }}" placeholder="Masukkan nama produk" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="category_id" class="form-label"><i class="bi bi-tags"></i> Kategori</label>
                                        <select class="form-select" id="category_id" name="category_id" required>
                                            <option selected disabled>Pilih Kategori</option>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_category }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="brand_id" class="form-label"><i class="bi bi-award"></i> Brand</label>
                                        <select class="form-select" id="brand_id" name="brand_id" required>
                                            <option selected disabled>Pilih Brand</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->brand_id }}" {{ old('brand_id') == $brand->brand_id ? 'selected' : '' }}>{{ $brand->nama_brand }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="harga" class="form-label"><i class="bi bi-currency-dollar"></i> Harga per Jam (Rp)</label>
                                        <input type="number" class="form-control" id="harga" name="harga" value="{{ old('harga') }}" placeholder="Contoh: 15000" min="0" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="stok" class="form-label"><i class="bi bi-boxes"></i> Stok</label>
                                        <input type="number" class="form-control" id="stok" name="stok" value="{{ old('stok') }}" placeholder="Contoh: 5" min="0" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label"><i class="bi bi-card-text"></i> Deskripsi</label>
                                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi produk">{{ old('deskripsi') }}</textarea>
                                </div>

                                {{-- Upload Gambar --}}
                                <div class="mb-4">
                                    <label for="gambar" class="form-label"><i class="bi bi-image"></i> Gambar Produk</label>
                                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                    <small class="text-muted">Format: JPEG, PNG, JPG, WEBP. Maks: 2MB</small>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Simpan
                                    </button>
                                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
