@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<h1>Keranjang</h1>
@if($items->isEmpty())
    <p>Keranjang kosong. Belanja sekarang.</p>
    <a href="{{ route('shop.index') }}">
        Belanja Sekarang
    </a>
@else
    <p>
        Modul Praktikum Laravel Penjualan Online Kompleks
        | Git Milestones 37
    </p>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td>
                        {{ $item['product']->name }}
                    </td>
                    <td>
                        Rp{{ number_format($item['product']->price, 2, ',', '.') }}
                    </td>
                    <td>
                        <form
                            action="{{ route('cart.update', $item['product']->id) }}"
                            method="POST">
                            @csrf
                            @method('PATCH')
                            <input
                                type="number"
                                name="quantity"
                                value="{{ $item['quantity'] }}"
                                min="1"
                                max="{{ $item['product']->stock }}"
                                required>
                            <button type="submit">
                                Update
                            </button>
                        </form>
                    </td>
                    <td>
                        Rp{{ number_format($item['lineTotal'], 2, ',', '.') }}
                    </td>
                    <td>
                        <form
                            action="{{ route('cart.destroy', $item['product']->id) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <h3>
        Subtotal:
        Rp{{ number_format($subtotal, 2, ',', '.') }}
    </h3>
    @if(Route::has('checkout.index'))
        <a href="{{ route('checkout.index') }}">
            Lanjut Checkout
        </a>
    @endif
@endif
@endsection
