@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark fw-bold">Edit Produk</div>
            <div class="card-body">
                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori (Tahan CTRL untuk pilih lebih dari 1)</label>
                        <select name="categories[]" class="form-select" multiple required style="height: 120px;">
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" 
                                    @if($product->categories->contains($c->id)) selected @endif>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Update Produk</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection