
@extends('layouts.app')

@section('title', $product->name)

@section('content')

<section class="product-detail">

    <div class="product-image">

        @if($product->image)

            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
            >

        @else

            <div class="product-placeholder">
                Tidak ada gambar produk
            </div>

        @endif

    </div>

    <div class="product-info">

        <p>
            {{ $product->category->name ?? 'Kategori' }}
            |
            {{ $product->sku }}
        </p>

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
            )

                <form
                    action="{{ route('cart.store', $product->id) }}"
                    method="POST"
                >

                    @csrf

                    <div>

                        <label for="quantity">
                            Jumlah
                        </label>

                        <input
                            type="number"
                            name="quantity"
                            id="quantity"
                            value="1"
                            min="1"
                            max="{{ $product->stock }}"
                            required
                        >

                    </div>

                    <button type="submit">
                        Tambah ke Keranjang
                    </button>

                </form>

            @elseif($product->stock === 0)

                <p>Stok habis.</p>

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
