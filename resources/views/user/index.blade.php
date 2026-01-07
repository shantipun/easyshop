@extends('user.layouts.main')

@push('title')
<title>Dashboard - User</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="my-4">Dashboard</h1>

            <div class="row">
                {{-- User Card --}}
                <div class="col-xl-6 col-md-6">
                    <div class="card bg-primary text-white mb-4">
                        <div class="card-body mx-auto">
                            <img 
                                src="{{ $user->image ? asset('storage/'.$user->image) : asset('dashboard/assets/img/review/user.png') }}"
                                style="width:150px"
                                alt="User">
                        </div>
                        <div class="my-3">
                            <h5 class="text-center text-dark">
                                {{ $user->name }}
                            </h5>
                        </div>
                    </div>
                </div>

                {{-- Billing Info --}}
                <div class="col-xl-6 col-md-6">
                    <div class="card bg-info text-white mb-4" style="height:250px">
                        <div class="card-body my-4">
                            <h5 class="text-center text-dark">Billing Address</h5>

                            <span class="text-dark">
                                <strong>Email:</strong> {{ $user->email }}
                            </span><br>

                            

                            <span class="text-dark">
                                <strong>Address:</strong> {{ $user->address ?? 'N/A' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Orders --}}
            <div class="row">
                <div class="col-12">
                    <div class="d-flex">
                        <h4>Recent Orders</h4>
                        <div class="ms-auto">
                            <a href="{{ route('user.orders') }}" class="btn btn-dark btn-sm">
                                View All
                            </a>
                        </div>
                    </div>

                    <table class="table" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                                    <td>Rs. {{ $order->total }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($order->status == 'processing') text-bg-warning
                                            @elseif($order->status == 'delivered') text-bg-success
                                            @else text-bg-info
                                            @endif
                                        ">
                                            {{ ucfirst($order->status) }}
                                        </span>

                                        <a href="{{ route('user.order.detail', $order->id) }}"
                                           class="text-decoration-none mx-2">
                                            View details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        No orders found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
@endsection
