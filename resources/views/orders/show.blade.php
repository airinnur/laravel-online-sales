
@extends('layouts.app')

@section('title', $order->code)

@section('content')

<section class="order-detail">

    <h1>
        Detail Pesanan {{ $order->code }}
    </h1>

    <p>
        Status:
        <strong>
            {{ strtoupper($order->status) }}
        </strong>
    </p>

    <div class="order-information">

        <h2>Informasi Penerima</h2>

        <p>
            Penerima:
            {{ $order->recipient_name }}
        </p>

        <p>
            No. Telepon:
            {{ $order->phone }}
        </p>

        <p>
            Alamat:
            {{ $order->address }}
        </p>

        <p>
            Pengiriman:
            {{ $order->shipping_courier }}
            {{ $order->shipping_service }}
            -
            {{ $order->shipping_eta }}
        </p>

    </div>

    <div class="order-items">

        <h2>Daftar Produk</h2>

        <table>

            <thead>

                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>

            </thead>

            <tbody>

                @foreach($order->items as $item)

                    <tr>

                        <td>
                            {{ $item->product_name }}
                        </td>

                        <td>
                            Rp{{ number_format($item->price, 2, ',', '.') }}
                        </td>

                        <td>
                            {{ $item->quantity }}
                        </td>

                        <td>
                            Rp{{ number_format($item->subtotal, 2, ',', '.') }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="order-summary">

        <p>
            Subtotal:
            Rp{{ number_format($order->subtotal, 2, ',', '.') }}
        </p>

        <p>
            Ongkir:
            Rp{{ number_format($order->shipping_cost, 2, ',', '.') }}
        </p>

        <h3>
            Total:
            Rp{{ number_format($order->grand_total, 2, ',', '.') }}
        </h3>

    </div>

</section>

@endsection
