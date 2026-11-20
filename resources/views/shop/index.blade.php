@extends('layouts.app')

@section('title', 'Pilihan untuk keseharian')

@section('content')

<section class="hero">
    <div>
        <span class="eyebrow">Pilihan untuk keseharian</span>
        <h1>Hal kecil yang bikin harimu lebih nyaman.</h1>
        <p>
            Temukan kebutuhan rumah, aksesori, dan elektronik pilihan.
            Harga jelas, stok tersedia, siap menemani aktivitasmu.
        </p>
        <div class="hero-bottom">
            <span>Informasi stok langsung</span>
            <span>Pilihan ekspedisi</span>
            <span>Riwayat pesanan lengkap</span>
        </div>
    </div>
    <div class="hero-art">🛍️</div>
</section>

<section>
    <div class="section-heading">
        <h2>Temukan pilihanmu</h2>
        <span class="muted">{{ $products->total() }} produk ditemukan</span>
    </div>

    <form class="card filters" action="{{ route('shop.index') }}" method="GET">
        <div class="row">
            <label>Cari produk
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau SKU produk...">
            </label>

            <label>Kategori
                <select name="category">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>Urutkan
                <select name="sort">
                    <option value="">Terbaru</option>
                    <option value="price_asc" @selected(request('sort') == 'price_asc')>Harga termurah</option>
                    <option value="price_desc" @selected(request('sort') == 'price_desc')>Harga termahal</option>
                    <option value="name" @selected(request('sort') == 'name')>Nama A–Z</option>
                </select>
            </label>

            <label>Harga minimum
                <input type="number" name="min_price" value="{{ request('min_price') }}" min="0">
            </label>

            <label>Harga maksimum
                <input type="number" name="max_price" value="{{ request('max_price') }}" min="0">
            </label>

            <label>
                <input type="checkbox" name="ready" value="1" @checked(request()->boolean('ready'))>
                Stok tersedia
            </label>

            <div class="filter-actions">
                <button type="submit" class="btn">Terapkan filter</button>
                <a class="btn btn-light" href="{{ route('shop.index') }}">Reset</a>
            </div>
        </div>
    </form>

    <div class="grid product-grid">
        @forelse($products as $product)
            <article class="card product-card">
                <a href="{{ route('shop.show', $product->slug) }}">
                    @if($product->image)
                        <img class="thumb" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <div class="thumb product-placeholder">□</div>
                    @endif
                </a>

                <div class="product-info">
                    <span class="muted">{{ $product->category->name ?? 'Tanpa kategori' }}</span>
                    <h3>{{ $product->name }}</h3>
                    <div class="price">Rp{{ number_format($product->price, 2, ',', '.') }}</div>

                    @if($product->stock > 0)
                        <div class="stock">{{ $product->stock }} tersedia</div>
                    @else
                        <div class="stock empty">Stok habis</div>
                    @endif

                    <a class="btn" href="{{ route('shop.show', $product->slug) }}">Lihat produk ↗</a>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h3>Belum ada produk yang cocok</h3>
                <p class="muted">Coba kata kunci lain atau reset filter pencarian.</p>
                <a class="btn" href="{{ route('shop.index') }}">Lihat semua produk</a>
            </div>
        @endforelse
    </div>

    {{ $products->links() }}
</section>

@endsection
