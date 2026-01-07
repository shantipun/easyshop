@extends('vendor.layouts.main')

@push('title')
<title>Dashboard - Vendor</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="my-4">Dashboard</h1>

            <div class="row">
                {{-- Total Orders --}}
                <div class="col-xl-4 col-md-4">
                    <div class="card bg-primary text-white mb-4">
                        <div class="card-body mx-auto mt-4">
                            <h5 class="text-dark">Total Orders</h5>
                        </div>
                        <div class="mb-4">
                            <h2 class="text-center text-dark">{{ $totalOrders ?? 0 }}</h2>
                        </div>
                    </div>
                </div>

                {{-- Total Sale --}}
                <div class="col-xl-4 col-md-4">
                    <div class="card bg-warning text-white mb-4">
                        <div class="card-body mx-auto mt-4">
                            <h5 class="text-dark">Total Sale</h5>
                        </div>
                        <div class="mb-4">
                            <h2 class="text-center text-dark">Rs. {{ $totalSale ?? 0 }}</h2>
                        </div>
                    </div>
                </div>

                {{-- Pending Orders --}}
                <div class="col-xl-4 col-md-4">
                    <div class="card bg-danger text-white mb-4">
                        <div class="card-body mx-auto mt-4">
                            <h5 class="text-dark">Pending Orders</h5>
                        </div>
                        <div class="mb-4">
                            <h2 class="text-center text-dark">{{ $pendingOrders ?? 0 }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent Orders Table --}}
            <div class="row">
                <div class="col-12">
                    <div class="d-flex">
                        <h4>Recent Orders</h4>
                        <div class="ms-auto">
                            <a href="{{ route('vendor.orders') }}" class="btn btn-dark btn-sm">View All</a>
                        </div>
                    </div>

                    <table class="table" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Order Id</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <th scope="row">#{{ $order->id }}</th>
                                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                                    <td>Rs. {{ $order->total }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($order->status == 'processing') text-bg-warning
                                            @elseif($order->status == 'delivered') text-bg-success
                                            @elseif($order->status == 'on the way') text-bg-info
                                            @else text-bg-secondary
                                            @endif
                                        ">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('vendor.order.detail', $order->id) }}" class="text-decoration-none mx-2">View details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No recent orders found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

@endsection
