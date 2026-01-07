@extends('layouts.main')

@push('title')
<title>Cart Detail</title>
@endpush

@section('content')

<div class="container-fluid bg-light p-5">
    <h1 class="text-center text-secondary">
        <i class="fa-solid fa-basket-shopping"></i> Cart Detail
    </h1>
</div>

<section>
    <div class="container">
        <div class="row my-5">
            <div class="col-lg-12">
                @if(session('cart') && count(session('cart')) > 0)
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach(session('cart') as $id => $details)
                                @php $subtotal = $details['price'] * $details['quantity']; $total += $subtotal; @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex">
                                            <div>
                                                <img src="{{ asset('assets/images/products/'.$details['image']) }}" style="width:70px;" class="rounded-3">
                                            </div>
                                            <div class="p-3"><h6>{{ $details['name'] }}</h6></div>
                                        </div>
                                    </td>
                                    <td>रु.{{ $details['price'] }}</td>
                                    <td>{{ $details['quantity'] }}</td>
                                    <td>रु.{{ $subtotal }}</td>
                                    <td>
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-close" aria-label="Close"></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-center">Your cart is empty!</p>
                @endif
            </div>

            @if(session('cart') && count(session('cart')) > 0)
            <div class="col-lg-5 ms-auto my-5">
                <h3>Price Details</h3><hr>
                <div class="d-flex justify-content-between">
                    <h5>Subtotal</h5>
                    <h5>रु.{{ $total }}</h5>
                </div>
                <div class="d-flex justify-content-between">
                    <h5>Discounts</h5>
                    <h5>रु.0</h5>
                </div>
                <div class="d-flex justify-content-between">
                    <h5>Delivery Charges</h5>
                    <h5>Free</h5>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <h4>Total</h4>
                    <h5>रु.{{ $total }}</h5>
                </div>
                <div class="mt-4">
                   <a href="{{ route('checkout') }}" class="btn theme-orange-btn text-light rounded-pill w-100">
                        Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>
            </div>
            @endif
        </div>
    </div>
</section>

@endsection
