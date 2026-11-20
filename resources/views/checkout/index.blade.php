
@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

<section class="checkout-page">

    <h1>Checkout</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        action="{{ route('checkout.store') }}"
        method="POST"
    >

        @csrf

        <div class="form-group">

            <label for="recipient_name">
                Nama Penerima
            </label>

            <input
                type="text"
                name="recipient_name"
                id="recipient_name"
                value="{{ old('recipient_name', auth()->user()->name) }}"
                required
            >

        </div>

        <div class="form-group">

            <label for="phone">
                No. Telepon
            </label>

            <input
                type="text"
                name="phone"
                id="phone"
                value="{{ old('phone') }}"
                required
            >

        </div>

        <div class="form-group">

            <label for="address">
                Alamat
            </label>

            <textarea
                name="address"
                id="address"
                rows="4"
                required
            >{{ old('address') }}</textarea>

        </div>

        <div class="form-group">

            <label for="shipping_service_id">
                Ekspedisi
            </label>

            <select
                name="shipping_service_id"
                id="shipping_service_id"
                required
            >

                <option value="">
                    Pilih ekspedisi
                </option>

                @foreach ($shippingServices as $service)

                    <option
                        value="{{ $service->id }}"
                        {{ old('shipping_service_id') == $service->id ? 'selected' : '' }}
                    >
                        {{ $service->courier }}
                        -
                        {{ $service->service }}
                        ({{ $service->eta }})
                        -
                        Rp{{ number_format($service->cost, 2, ',', '.') }}
                    </option>

                @endforeach

            </select>

        </div>

        @if ($shippingServices->isEmpty())

            <p>
                Belum ada layanan pengiriman aktif.
                Hubungi admin sebelum checkout.
            </p>

        @else

            <button type="submit">
                Buat Pesanan
            </button>

        @endif

    </form>

    <div class="checkout-summary">

        <h2>Ringkasan Pesanan</h2>

        @foreach ($items as $item)

            <div class="summary-item">

                <p>
                    {{ $item['product']->name }}
                    x
                    {{ $item['quantity'] }}
                    =
                    Rp{{ number_format($item['lineTotal'], 2, ',', '.') }}
                </p>

            </div>

        @endforeach

        <hr>

        <p>
            <strong>Subtotal:</strong>
            Rp{{ number_format($subtotal, 2, ',', '.') }}
        </p>

        <p>
            <strong>Ongkos Kirim:</strong>
            Pilih ekspedisi
        </p>

        <p class="muted">
            Ongkir ditambahkan sesuai ekspedisi yang dipilih.
        </p>

    </div>

</section>

@endsection
