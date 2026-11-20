
@extends('layouts.app')
@section('title', $product->name)
@section('content')
<section class="product-detail">
    <div class="product-image">
        @if($product->image)
            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}">
        @else
            <div class="product-placeholder">
                Tidak ada gambar produk
            </div>
        @endif
    </div>
    <div class="product-info">
        <p>
            {{ $product->category->name }}|
            {{ $product->sku }}
        </p>
        <small>
            Modul Praktikum Laravel Penjualan Online Kompleks
            | Git Milestones 34
        </small>
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->description }}</p>
        <h2>
            Rp{{ number_format($product->price, 2, ',', '.') }}
        </h2>
        <p>
            Stok tersedia: {{ $product->stock }}
        </p>
        @auth
            @if(
                auth()->user()->role === 'customer'
                && $product->stock > 0
                && Route::has('cart.store'))
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <div>
                        <label for="quantity">Jumlah</label>
                        <input
                            type="number"
                            name="quantity"
                            id="quantity"
                            value="1"
                            min="1"
                            max="{{ $product->stock }}"
                            required>
                    </div>
                    <input
                        type="hidden"
                        name="product_id"
                        value="{{ $product->id }}">
                    <button type="submit">
                        Tambah ke Keranjang
                    </button>
                </form>
            @elseif($product->stock === 0)
                <p>
                    Stok habis. Cek kembali nanti.
                </p>
            @endif
        @else
            <p>
                <a href="{{ route('login') }}">
                    Login untuk berbelanja.
                </a>
            </p>
        @endauth
    </div>
</section>
@endsection
