@extends('layouts.main')

@push('title')
<title>Checkout</title>
@endpush

@section('content')

<div class="container-fluid bg-light p-5">
    <h1 class="text-center text-secondary">
        <i class="fa-solid fa-basket-shopping"></i> Checkout
    </h1>
</div>

<!-- Checkout billing information -->
<section>
    <div class="container my-5">
        <h2>Billing Details</h2>

        @if(session('success'))
            <div class="alert alert-success text-center mt-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-lg-12">
                <form action="{{ route('checkout.placeOrder') }}" method="POST">
                    @csrf
                    <div class="row my-3">
                        <div class="col-lg-6 mb-3">
                            <select class="form-select" name="country" required>
                                <option value="">Select your country</option>
                                <option value="Nepal">Nepal</option>
                                <option value="USA">USA</option>
                                <option value="UK">UK</option>
                                <option value="Japan">Japan</option>
                                <option value="China">China</option>
                            </select>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <input type="tel" name="phone" class="form-control" placeholder="Your Phone" required>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <input type="text" name="pin_code" class="form-control" placeholder="Pin Code">
                        </div>

                        <div class="col-lg-6 mb-3">
                            <input type="text" name="landmark" class="form-control" placeholder="Landmark">
                        </div>

                        <div class="col-lg-6 mb-3">
                            <select class="form-select" name="city" required>
                                <option value="">Select your city</option>
                                <option value="Dang">Dang</option>
                                <option value="Rolpa">Rolpa</option>
                                <option value="Pokhara">Pokhara</option>
                                <option value="Kathmandu">Kathmandu</option>
                                <option value="Rukum">Rukum</option>
                            </select>
                        </div>

                        <div class="col-lg-6 mb-3">
                            <select class="form-select" name="state" required>
                                <option value="">Select your state</option>
                                <option value="Ghorahi">Ghorahi</option>
                                <option value="Liwang">Liwang</option>
                                <option value="Tulsipur">Tulsipur</option>
                                <option value="Lamahi">Lamahi</option>
                                <option value="Holeri">Holeri</option>
                            </select>
                        </div>

                        <div class="col-lg-12 mb-3">
                            <textarea class="form-control" name="address" placeholder="Your Address" rows="4" required></textarea>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <h3>Your Orders</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp

                            @if(session('cart') && is_array(session('cart')) && count(session('cart')) > 0)
                                @foreach(session('cart') as $item)
                                    @php
                                        $subtotal = $item['price'] * $item['quantity'];
                                        $total += $subtotal;
                                    @endphp
                                    <tr>
                                        <td>{{ $item['name'] }} × {{ $item['quantity'] }}</td>
                                        <td>रु. {{ $subtotal }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="2" class="text-center text-danger">Your cart is empty!</td>
                                </tr>
                            @endif

                            <tr>
                                <th>Total</th>
                                <th>रु.{{ $total }}</th>
                            </tr>
                        </tbody>
                    </table>

                    @if(session('cart') && count(session('cart')) > 0)
                        <button type="submit" class="btn theme-orange-btn text-light rounded-pill w-100">
                    Place Order <i class="fa-solid fa-arrow-right"></i>
                </button>

                    @endif
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
