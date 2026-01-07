@extends('vendor.layouts.main')

@push('title')
<title>Vendor Order Detail</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            <h4 class="my-4">Order Details: #{{ $order->id }} ({{ $order->items->count() }} products)</h4>

            <div class="row my-3">
                <!-- Customer Info -->
                <div class="col-xl-6 col-md-6 border border-primary p-3">
                    <h5>Customer Information</h5>
                    <p><strong>Name:</strong> {{ $order->first_name }} {{ $order->last_name }}</p>
                    <p><strong>Email:</strong> {{ $order->email }}</p>
                    <p><strong>Phone:</strong> {{ $order->phone }}</p>
                    <p><strong>Shipping Address:</strong> {{ $order->address }}, {{ $order->city }}, {{ $order->state }}, {{ $order->country }}</p>
                </div>

                <!-- Order Summary -->
                <div class="col-xl-6 col-md-6 border border-primary p-3">
                    <h5>Order Summary</h5>
                    <p><strong>Order Id:</strong> #{{ $order->id }}</p>
                    <p><strong>Payment Method:</strong> {{ $order->payment_method ?? 'Cash on Delivery' }}</p>
                    <p><strong>Payment Status:</strong>
                        @if($order->payment_status == 'completed')
                            <span class="badge bg-success">Completed</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </p>
                    <p><strong>Sub Total:</strong> रु.{{ $order->items->sum(fn($i)=>$i->subtotal) }}</p>
                    <p><strong>Discount:</strong> {{ $order->discount ?? 0 }}%</p>
                   <p><strong>Total:</strong> Rs. {{ $order->total_amount ?? 0 }}</p>
                </div>
            </div>

            <!-- Order Progress -->
            <div class="row">
                <div class="col-xl-12 col-md-12 position-relative m-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-center">
                            <button class="btn btn-primary btn-sm rounded-circle">1</button>
                            <p class="mt-2">Order Placed</p>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary btn-sm rounded-circle">2</button>
                            <p class="mt-2">Processing</p>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary btn-sm rounded-circle">3</button>
                            <p class="mt-2">Completed</p>
                        </div>
                    </div>
                    <div class="position-relative mt-3">
                        <div class="bg-light" style="height: 4px; width: 100%; position: absolute; top: 18px; left: 0;"></div>
                        @php
                            $progress = match($order->status) {
                                'pending' => '33%',
                                'processing' => '66%',
                                'completed' => '100%',
                                default => '0%'
                            };
                        @endphp
                        <div class="bg-primary" style="height: 4px; width: {{ $progress }}; position: absolute; top: 18px; left: 0;"></div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="row my-5">
                <div class="col-xl-12 col-md-12">
                    <h4>Ordered Products</h4>
                    <table id="datatablesSimple" class="table table-striped table-bordered mt-3">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('assets/images/products/'.$item->product->image) }}" class="rounded-circle" style="width:75px;">
                                            <span class="ms-3">{{ $item->product->name }}</span>
                                        </div>
                                    </td>
                                    <td>रु.{{ $item->price }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>रु.{{ $item->subtotal }}</td>
                                    <td>
                                        @if($item->status == 'delivered')
                                            <span class="badge bg-success">Delivered</span>
                                        @elseif($item->status == 'shipped')
                                            <span class="badge bg-warning text-dark">Shipped</span>
                                        @elseif($item->status == 'canceled')
                                            <span class="badge bg-danger">Canceled</span>
                                        @else
                                            <span class="badge bg-primary">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('vendor.order.ship', $item->id) }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-truck"></i></a>
                                        <a href="{{ route('vendor.order.complete', $item->id) }}" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i></a>
                                        <a href="{{ route('vendor.order.cancel', $item->id) }}" class="btn btn-danger btn-sm"><i class="fa-solid fa-ban"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

@endsection
