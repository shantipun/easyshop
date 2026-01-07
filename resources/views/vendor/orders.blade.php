@extends('vendor.layouts.main')

@push('title')
<title>Vendor Orders</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h4 class="my-4">Orders</h4>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Order Id</th>
                        <th>Customer Name</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>
                            <ul>
                                @foreach($order->items as $item)
                                    {{-- Show only products belonging to this vendor --}}
                                    @if($item->vendor_id == auth()->user()->id)
                                        <li>{{ $item->product->name }} × {{ $item->quantity }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            रु. {{
                                $order->items
                                    ->where('vendor_id', auth()->user()->id)
                                    ->sum(fn($i) => $i->subtotal)
                            }}
                        </td>
                        <td>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($order->status == 'shipped')
                                <span class="badge bg-primary">Shipped</span>
                            @else
                                <span class="badge bg-success">Completed</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('vendor.order.ship', $order->id) }}" class="btn btn-primary btn-sm">Ship</a>
                            <a href="{{ route('vendor.order.complete', $order->id) }}" class="btn btn-success btn-sm">Complete</a>
                            <a href="{{ route('vendor.order.detail', $order->id) }}" class="btn btn-warning btn-sm">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No orders found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </main>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const table = document.querySelector("#datatablesSimple");
    if(table) {
        new simpleDatatables.DataTable(table, {
            searchable: true,
            fixedHeight: true,
            perPage: 10,
        });
    }
});
</script>
@endsection
