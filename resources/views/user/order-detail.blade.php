@extends('user.layouts.main')

@push('title')
<title>Order Detail</title>
@endpush

@section('content')

<div id="layoutSidenav_content">
    <main>
        <div class="container my-5">

            <h4 class="mb-3">Order #{{ $order->id }}</h4>

            {{-- Order Info --}}
            <div class="card mb-4 p-3">
                <p><strong>Date:</strong> {{ $order->created_at->format('d M Y') }}</p>
                <p><strong>Status:</strong>
                    <span class="badge bg-info">{{ ucfirst($order->status) }}</span>
                </p>
                <p><strong>Total:</strong> Rs. {{ number_format($order->total, 2) }}</p>
            </div>

            {{-- Products --}}
            <div class="card p-3">
                <h5>Ordered Products</h5>

                <table class="table mt-3">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('public/assets/images/products/' . $item->product->image) }}"
                                         width="60"
                                         class="me-3"
                                         alt="">
                                    {{ $item->product->name }}
                                </div>
                            </td>
                            <td>Rs. {{ $item->price }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rs. {{ $item->price * $item->quantity }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Back --}}
            <a href="{{ route('user.history') }}" class="btn btn-dark mt-4">
                Back to Orders
            </a>

        </div>
    </main>


@endsection
