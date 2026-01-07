@extends('layouts.main')

@push('title')
<title>{{ $product->name }} - Product Detail</title>
@endpush

@section('content')

<!-- Page Header -->
<div class="container-fluid bg-light p-5 text-center">
    <h1 class="text-secondary"><i class="fa-solid fa-list"></i> {{ $product->name }}</h1>
</div>

<section class="my-5">
  <div class="container">

    <div class="row">
        <!-- Product Image -->
        <div class="col-lg-4">
            <img src="{{ asset('uploads/products/' . $product->image) }}" class="rounded img-fluid" alt="{{ $product->name }}">
        </div>

        <!-- Product Info -->
        <div class="col-lg-8">
            <h2>{{ $product->name }}</h2>
            <h5>रु.{{ number_format($product->price,2) }}</h5>

            <!-- Ratings -->
            <div class="d-flex flex-row mb-3">
                <div>
                    @for($i=1; $i<=5; $i++)
                        <span class="fa fa-star {{ $i <= round($product->rating) ? 'checked text-warning' : '' }}"></span>
                    @endfor
                </div>
                <div class="ms-3">
                    <h6>{{ $product->reviews_count ?? 0 }} Customer Reviews</h6>
                </div>
            </div>

            <!-- Description -->
            <p>{{ $product->short_description }}</p>

            <!-- Quantity Selector -->
            <div class="d-flex flex-row mb-3 align-items-center">
                <div class="p-1"><h4>Quantity</h4></div>
                <div class="p-1">
                    <button class="btn btn-secondary btn-sm rounded-start-pill" id="qty-minus"><i class="fa-solid fa-minus"></i></button>
                    <input type="text" id="quantity" value="1" class="mx-2 text-center" style="width:40px;" readonly>
                    <button class="btn btn-secondary btn-sm rounded-end-pill" id="qty-plus"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div>

            <!-- Buttons -->
            <div class="mb-3">
                            <!-- Add to Cart -->
                <button id="add-to-cart-btn" data-id="{{ $product->id }}" class="btn theme-green-btn text-light rounded-pill me-2">
                Add to Cart
            </button>


                <!-- Buy Now -->
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="quantity" id="buy-now-quantity" value="1">
                    <input type="hidden" name="buy_now" value="1">
                    <button type="submit" class="btn theme-orange-btn text-light rounded-pill">
                        Buy Now
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- Full Description -->
    <div class="my-4">
        <h4>Product Description</h4>
        <p>{{ $product->description }}</p>
    </div>

    <!-- Related Products -->
    @if(isset($relatedProducts) && $relatedProducts->count())
<div class="my-5">
    <h2>Related Products</h2>
    <div class="row g-3">
        @foreach($relatedProducts as $related)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 border rounded-3 overflow-hidden shadow-sm related-card">
                <a href="{{ route('product.detail', $related->id) }}" class="text-decoration-none">
                    <div class="card-img-wrapper overflow-hidden">
                        <img src="{{ asset('uploads/products/' . $related->image) }}" 
                             class="card-img-top img-fluid related-img" 
                             alt="{{ $related->name }}" 
                             style="height:200px; object-fit:cover;">
                    </div>
                    <div class="card-body text-center">
                        <h6 class="text-truncate">{{ $related->name }}</h6>
                        <h5 class="text-success fw-bold">रु.{{ number_format($related->price,2) }}</h5>
                    </div>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

    <!-- Reviews -->
   <section class="mt-5">
       <h2>{{ $reviews->count() }} Reviews</h2>

       @foreach($reviews as $review)
       <div class="row mt-3">
           <div class="col-lg-1">
               <img src="{{ asset('assets/images/review/user.png') }}" class="rounded-circle img-fluid" alt="User">
           </div>
           <div class="col-lg-11">
               <h4>{{ $review->name }}</h4>
               <div class="d-flex justify-content-between">
                   <small>{{ $review->created_at->format('d M, Y') }}</small>
                   <div>
                       @for ($i = 0; $i < $review->rating; $i++)
                           <span class="fa fa-star checked text-warning"></span>
                       @endfor
                       @for ($i = $review->rating; $i < 5; $i++)
                           <span class="fa fa-star"></span>
                       @endfor
                   </div>
               </div>
               <p>{{ $review->comment }}</p>
           </div>
       </div>
       <hr>
       @endforeach
   </section>

   <!-- Add Review Form -->
   <section class="mt-4">
       <h3>Add a Review</h3>

       @if(session('success'))
           <div class="alert alert-success">{{ session('success') }}</div>
       @endif

       @if($errors->any())
           <div class="alert alert-danger">
               <ul class="mb-0">
                   @foreach($errors->all() as $error)
                       <li>{{ $error }}</li>
                   @endforeach
               </ul>
           </div>
       @endif

       <form action="{{ route('product.review', $product->id) }}" method="POST">
           @csrf
           <div class="form-text mb-3">Rate this Product?
               <span class="fa fa-star"></span>
               <span class="fa fa-star"></span>
               <span class="fa fa-star"></span>
               <span class="fa fa-star"></span>
               <span class="fa fa-star"></span>
           </div>
           <div class="row my-3">
               <div class="col-lg-6 mb-3">
                   <input type="text" name="name" class="form-control form-control-lg" placeholder="Your name" required>
               </div>
               <div class="col-lg-6 mb-3">
                   <input type="email" name="email" class="form-control form-control-lg" placeholder="Your email" required>
               </div>
               <div class="col-lg-12 mb-3">
                   <textarea name="comment" class="form-control form-control-lg" placeholder="Your message" rows="4" required></textarea>
               </div>
               <div class="col-lg-12 mb-3">
                   <label for="rating">Rating (1-5)</label>
                   <input type="number" name="rating" id="rating" class="form-control" min="1" max="5" value="5">
               </div>
               <div>
                   <button type="submit" class="btn theme-orange-btn btn-sm text-light rounded-pill">
                       Post a Comment <i class="fa-solid fa-arrow-right"></i>
                   </button>
               </div>
           </div>
       </form>
   </section>

  </div>
</section>

<!-- Quantity Increment/Decrement JS -->
<script>

document.addEventListener('DOMContentLoaded', function() {
    const addToCartBtn = document.getElementById('add-to-cart-btn');
    const qtyInput = document.getElementById('quantity');

    addToCartBtn.addEventListener('click', function() {
        const productId = this.getAttribute('data-id');
        const quantity = parseInt(qtyInput.value);

        fetch("{{ route('cart.add.ajax') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        })
        .then(res => res.json())
        .then(data => {
            // Update navbar cart count
            const cartCount = document.getElementById('navbar-cart-count');
            if(cartCount) cartCount.textContent = data.count;

            // Optional: show toast or popup
            alert('Added to cart!');
        })
        .catch(err => console.error(err));
    });
});


</script>

@endsection
