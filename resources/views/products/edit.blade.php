{{-- PRODUCTS/EDIT.BLADE.PHP - Form Edit Produk (CRUD: Update) --}}
@extends('layouts.main')

@section('title', 'Edit Produk - QuadraPlay')

@section('content')
    <header class="bg-primary text-white py-4">
        <div class="container">
            <h1 class="mb-1"><i class="bi bi-pencil-square"></i> Edit Produk</h1>
            <p class="mb-0">Edit data produk: <strong>{{ $product->nama_product }}</strong></p>
        </div>
    </header>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="bi bi-pencil"></i> Form Edit Produk</h5>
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

                            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="nama_product" class="form-label"><i class="bi bi-box"></i> Nama Produk</label>
                                    <input type="text" class="form-control" id="nama_product" name="nama_product" value="{{ old('nama_product', $product->nama_product) }}" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="category_id" class="form-label"><i class="bi bi-tags"></i> Kategori</label>
                                        <select class="form-select" id="category_id" name="category_id" required>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->nama_category }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="brand_id" class="form-label"><i class="bi bi-award"></i> Brand</label>
                                        <select class="form-select" id="brand_id" name="brand_id" required>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->brand_id }}" {{ old('brand_id', $product->brand_id) == $brand->brand_id ? 'selected' : '' }}>{{ $brand->nama_brand }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="harga" class="form-label"><i class="bi bi-currency-dollar"></i> Harga per Jam (Rp)</label>
                                        <input type="number" class="form-control" id="harga" name="harga" value="{{ old('harga', $product->harga) }}" min="0" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="stok" class="form-label"><i class="bi bi-boxes"></i> Stok</label>
                                        <input type="number" class="form-control" id="stok" name="stok" value="{{ old('stok', $product->stok) }}" min="0" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label"><i class="bi bi-card-text"></i> Deskripsi</label>
                                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                                </div>

                                {{-- Upload Gambar --}}
                                <div class="mb-4">
                                    <label for="gambar" class="form-label"><i class="bi bi-image"></i> Gambar Produk</label>
                                    @if($product->gambar)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_product }}" class="rounded" style="width: 120px; height: 120px; object-fit: cover;">
                                            <small class="d-block text-muted mt-1">Gambar saat ini</small>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="bi bi-save"></i> Update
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
