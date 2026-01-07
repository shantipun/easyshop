@extends('layouts.main')

@push('title')
<title>Home page</title>
@endpush

@section('content')

<!-- ===================== -->
<!-- Carousel -->
<!-- ===================== -->
<div id="carouselExampleIndicators" class="carousel slide mb-5" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{ asset('assets/images/slider1.png') }}" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('assets/images/slider2.png') }}" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('assets/images/slider3.png') }}" class="d-block w-100">
    </div>
  </div>

  <!-- Optional: indicators -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
  </div>

  <!-- Optional: controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>


<!-- ===================== -->
<!-- Top Deals -->
<!-- ===================== -->
<section class="mb-5">
  <div class="container">
    <div class="d-flex justify-content-between mb-3">
      <h2>Top Deals</h2>
    </div>

    <div class="row">
      @forelse($topDeals as $product)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
          <div class="card h-100">
            <a href="{{ route('product.detail', $product->id) }}">
              <img src="{{ asset('uploads/products/'.$product->image) }}"
                  class="card-img-top"
                  style="height:220px;object-fit:cover">
          </a>

            

            <div class="card-body text-center">
              <h6>{{ $product->name }}</h6>
              <h5>रु. {{ $product->price }}</h5>
            </div>
          </div>
        </div>
      @empty
        <p class="text-center">No products found.</p>
      @endforelse
    </div>
  </div>
</section>

<!-- ===================== -->
<!-- Best of Electronics -->
<!-- ===================== -->
<section class="mb-5">
  <div class="container">
    <h2 class="mb-3">Best of Electronics</h2>

    <div class="row">
      @forelse($electronics as $product)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
          <div class="card h-100">
           <a href="{{ route('product.detail', $product->id) }}">
              <img src="{{ asset('uploads/products/'.$product->image) }}"
                  class="card-img-top"
                  style="height:220px;object-fit:cover">
          </a>

            <div class="card-body text-center">
              <h6>{{ $product->name }}</h6>
              <h5>रु. {{ $product->price }}</h5>
            </div>
          </div>
        </div>
      @empty
        <p class="text-center">No electronics available.</p>
      @endforelse
    </div>
  </div>
</section>

<!-- ===================== -->
<!-- Popular Categories -->
<!-- ===================== -->
<section class="mb-5">
  <div class="container">

    @foreach($categories as $category)
      @if($category->products->count())
        <div class="d-flex justify-content-between mb-3">
          <h2>{{ $category->name }}</h2>
        </div>

        <div class="row mb-4">
          @foreach($category->products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
              <div class="card h-100">
               <a href="{{ route('product.detail', $product->id) }}">
                <img src="{{ asset('uploads/products/'.$product->image) }}"
                  class="card-img-top"
                  style="height:220px;object-fit:cover">
               </a>
                <div class="card-body text-center">
                  <h6>{{ $product->name }}</h6>
                  <h5>रु. {{ $product->price }}</h5>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    @endforeach

  </div>
</section>

<!-- ===================== -->
<!-- Recently Viewed -->
<!-- ===================== -->
<section class="mb-5">
  <div class="container">
    <h2 class="mb-3">Recently Viewed</h2>

    <div class="row">
      @forelse($recentlyViewed as $product)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
          <div class="card h-100">
            <img src="{{ asset('uploads/products/'.$product->image) }}"
                 class="card-img-top"
                 style="height:220px;object-fit:cover">

            <div class="card-body text-center">
              <h6>{{ $product->name }}</h6>
              <h5>रु. {{ $product->price }}</h5>
            </div>
          </div>
        </div>
      @empty
        <p class="text-center">No recently viewed products.</p>
      @endforelse
    </div>
  </div>
</section>

@endsection
