@extends('layouts.main')

@section('content')
<div class="container my-5">
    <!-- Category & Subcategory Heading -->
    <h2 class="mb-4">{{ $category->name }} &gt; {{ $subcategory->name }}</h2>

    @if($products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card product-card border rounded-3 overflow-hidden position-relative">
                        @php
                            $imagePath = public_path('uploads/products/' . $product->image);
                            $imageUrl = ($product->image && file_exists($imagePath))
                                        ? asset('uploads/products/' . $product->image)
                                        : asset('images/no-image.png');
                        @endphp

                        <!-- Product Image -->
                        <div class="position-relative overflow-hidden" style="height: 220px;">
                            <img src="{{ $imageUrl }}" 
                                 class="img-fluid w-100 h-100 product-image" 
                                 style="object-fit: cover;" 
                                 alt="{{ $product->name }}">

                            <!-- Optional Badge -->
                            <span class="badge bg-success position-absolute top-0 start-0 m-2">New</span>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body text-center">
                            <!-- Product Name -->
                            <h5 class="card-title text-truncate" title="{{ $product->name }}">
                                {{ $product->name }}
                            </h5>

                            <!-- Price -->
                            <p class="card-text text-success fw-bold mb-2">
                                ${{ number_format($product->price, 2) }}
                            </p>

                            <!-- Buttons Always Visible -->
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('product.detail', $product->id) }}" 
                                   class="btn btn-primary btn-sm w-50">
                                   View
                                </a>
                                <button class="btn btn-success btn-sm w-50 add-cart-btn" data-id="{{ $product->id }}">
                                   Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">No products found in this subcategory.</p>
    @endif
</div>

<!-- CSS for Flipkart-style cards -->
<style>
.product-card {
    transition: transform 0.3s, box-shadow 0.3s;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    background-color: #fff;
    overflow: hidden;
    cursor: pointer;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}
.product-card .product-image {
    transition: transform 0.3s;
}
.product-card:hover .product-image {
    transform: scale(1.05);
}
</style>

<!-- JS for Add to Cart (temporary alert / AJAX placeholder) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.add-cart-btn');
    buttons.forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            alert('Product ID ' + productId + ' added to cart!');
            // TODO: Replace alert with real AJAX request to add product to cart
        });
    });
});
</script>
@endsection
