@extends('user.layouts.main')

@push('title')
<title>Order - History</title>
@endpush

@section('content')

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            <div class="row my-5">
                <div class="col-xl-12 col-md-12">

                    <div class="d-flex mb-3">
                        <h4>Order History</h4>
                        <div class="ms-auto">
                            <a href="{{ route('user.history') }}" class="text-decoration-none btn btn-dark btn-sm">
                                View All
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table" id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th>Order Id</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <th scope="row">#{{ $order->id }}</th>

                                        <td>
                                            {{ $order->created_at->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            Rs. {{ number_format($order->total, 2) }}
                                            ({{ $order->orderItems->count() }} products)
                                        </td>

                                        <td>
                                            <span class="badge
                                                @if($order->status == 'pending') text-bg-warning
                                                @elseif($order->status == 'processing') text-bg-info
                                                @elseif($order->status == 'completed') text-bg-success
                                                @else text-bg-secondary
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
                                        <td colspan="4" class="text-center text-muted">
                                            No orders found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </main>


@endsection
