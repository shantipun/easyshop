@extends('admin.layouts.main')
@push('title')
<title>Order Details - Admin</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            {{-- Order Header --}}
            <div class="row my-5">
                <h6>
                    Order Details: {{ $order->created_at->format('M d, Y') }}. 
                    ({{ $order->orderItems->count() }} products)
                </h6>

                {{-- Customer Information --}}
                <div class="col-xl-6 col-md-6 mt-3 border border-primary p-3">
                    <h5 class="text-dark">Customer Information</h5>
                    <span class="text-dark"><strong>Name:</strong> {{ $order->user->name ?? '-' }}</span><br>
                    <span class="text-dark"><strong>Email:</strong> {{ $order->user->email ?? '-' }}</span><br>
                    <span class="text-dark"><strong>Phone:</strong> {{ $order->user->phone ?? '-' }}</span><br>
                    <span class="text-dark"><strong>Shipping Address:</strong> {{ $order->shipping_address ?? '-' }}</span><br>
                </div>

                {{-- Order Summary --}}
                <div class="col-xl-6 col-md-6 mt-3 border border-primary p-3">
                    <h5 class="text-dark">Order Summary</h5>
                    <span class="text-dark"><strong>Order Id:</strong> {{ $order->id }}</span><br>
                    <span class="text-dark"><strong>Payment Method:</strong> {{ $order->payment_method }}</span><br>
                    <span class="text-dark"><strong>Payment Status:</strong>
                        @if($order->payment_status == 'completed')
                            <span class="badge text-bg-success">Completed</span>
                        @else
                            <span class="badge text-bg-warning">{{ ucfirst($order->payment_status) }}</span>
                        @endif
                    </span><br>
                    <span class="text-dark"><strong>Sub Total:</strong> Rs. {{ $order->subtotal }}</span><br>
                    <span class="text-dark"><strong>Discount:</strong> {{ $order->discount ?? 0 }}%</span><br>
                    <span class="text-dark"><strong>Total:</strong> Rs. {{ $order->total }}</span><br>
                </div>
            </div>

            {{-- Order Progress --}}
            <div class="row">
                <div class="col-xl-12 col-md-12">
                    <div class="position-relative m-4">
                        <div class="container my-4">
                            <div class="d-flex justify-content-between align-items-center">
                                {{-- Step 1 --}}
                                <div class="text-center">
                                    <button class="btn btn-primary btn-sm rounded-circle">1</button>
                                    <p class="mt-2">Order Placed</p>
                                </div>

                                {{-- Step 2 --}}
                                <div class="text-center">
                                    <button class="btn btn-primary btn-sm rounded-circle">2</button>
                                    <p class="mt-2">Processing</p>
                                </div>

                                {{-- Step 3 --}}
                                <div class="text-center">
                                    <button class="btn btn-primary btn-sm rounded-circle">3</button>
                                    <p class="mt-2">Completed</p>
                                </div>
                            </div>

                            {{-- Progress line --}}
                            <div class="position-relative mt-3">
                                <div class="bg-light" style="height: 4px; width: 100%; position: absolute; top: 18px; left: 0;"></div>
                                <div class="bg-primary" style="height: 4px; width: 
                                    {{ $order->status == 'completed' ? '100%' : ($order->status == 'processing' ? '66%' : '33%') }};
                                    position: absolute; top: 18px; left: 0;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ordered Products Table --}}
            <div class="row my-5">
                <div class="col-xl-12 col-md-12">
                    <div class="d-flex">
                        <h4>Ordered Products</h4>
                        <div class="ms-auto">
                            <a class="text-decoration-none btn btn-dark btn-sm" href="{{ route('admin.orders.index') }}">View All</a>
                        </div>
                    </div>

                    <div class="mt-3">
                        <table id="datatablesSimple" class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Sub Total</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <th>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <img src="{{ asset($item->product->image ?? 'dashboard/assets/img/products/1.jpg') }}" 
                                                     style="width:75px;" alt="{{ $item->product->name ?? '' }}" class="rounded-circle">
                                            </div>
                                            <div class="p-3">{{ $item->product->name ?? '-' }}</div>
                                        </div>
                                    </th>
                                    <td>Rs. {{ $item->price }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rs. {{ $item->price * $item->quantity }}</td>
                                    <td>
                                        <span class="badge 
                                            {{ $item->status == 'delivered' ? 'text-bg-success' : ($item->status == 'shipped' ? 'text-bg-warning' : 'text-bg-danger') }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        {{-- Example actions --}}
                                        <a href="{{ url('vendor/edit-product/'.$item->product->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-truck"></i>
                                        </a>
                                        <a href="#" class="btn btn-success btn-sm">
                                            <i class="fa-solid fa-check"></i>
                                        </a>
                                        <a href="{{ url('vendor/order-detail/'.$item->id) }}" class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-ban"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </main>

@endsection
