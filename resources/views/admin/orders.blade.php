@extends('admin.layouts.main')
@push('title')
<title>Dashboard -Admin</title>
@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                    
            <div class="row my-5">
                <div class="col-xl-12 col-md-12">
                    <div class="d-flex">
                        <h4>Orders</h4>
                        <div class="ms-auto">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-dark btn-sm text-decoration-none">View All</a>
                        </div>
                    </div>

                    <div class="mt-3">
                        <table class="table" id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th scope="col">Order Id</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Commission(%)</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <th scope="row">{{ $order->id }}</th>
                                    <td>{{ $order->user->name ?? '-' }}</td>
                                    <td>Rs. {{ $order->total }}</td>
                                    <td>Rs. {{ $order->commission ?? '0' }}</td>
                                    <td>
                                        @if($order->status == 'pending')
                                            <span class="badge text-bg-warning">Pending</span>
                                        @elseif($order->status == 'delivered')
                                            <span class="badge text-bg-success">Delivered</span>
                                        @elseif($order->status == 'ontheway')
                                            <span class="badge text-bg-info">On the way</span>
                                        @else
                                            <span class="badge text-bg-secondary">{{ ucfirst($order->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.orders.detail', $order->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fa-solid fa-eye"></i>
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
