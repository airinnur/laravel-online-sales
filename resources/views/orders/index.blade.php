
@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')

<section class="orders-page">

    <h1>Pesanan Saya</h1>

    @if($orders->isEmpty())

        <p>
            Belum ada pesanan.
        </p>

    @else

        <div class="table-responsive">

            <table>

                <thead>

                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($orders as $order)

                        <tr>

                            <td>
                                {{ $order->code }}
                            </td>

                            <td>
                                {{ $order->ordered_at->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                Rp{{ number_format($order->grand_total, 2, ',', '.') }}
                            </td>

                            <td>
                                {{ strtoupper($order->status) }}
                            </td>

                            <td>
                                <a href="{{ route('orders.show', $order) }}">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        {{ $orders->links() }}

    @endif

</section>

@endsection
