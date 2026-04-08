@extends('layouts.app')
@section('content')
<h2 class="mb-4">Daftar Produk</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td>
                        @foreach($p->categories as $c)
                            <span class="badge bg-secondary">{{ $c->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        <form action="{{ route('cart.add', $p->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Tambah ke Keranjang</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection