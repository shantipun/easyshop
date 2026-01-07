@extends('layouts.main')

@push('title')
<title>Category page</title>

@endpush
@section('content')

<div class="container-fluid bg-light p-5 text-center">
<h1 classs="text-center"><i class="fa-solid fa-layer-group"></i>Category</h1>
</div>

<!-- Products -->

<section class="mt-5">
  <div class="container">
   
    <div class="row theme-products">
      <div class="col-lg-3 mb-4">

      <div class="card">
  <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/1.jpg')}}" class="card-img-top" alt="..."></a>
  <div class="card-body">
       <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Campus Shoes</a></h6>
    <h5 class="card-title text-center">500</h5>
    
  </div>
  </div>

      </div>
    <div class="col-lg-3 mb-4">

      <div class="card">
  <a href="#"><img src="{{asset('assets/images/products/2.jpg')}}" class="card-img-top" alt="..."></a>
  <div class="card-body">
       <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Apple Watch</a></h6>
    <h5 class="card-title text-center">1500</h5>
    
  </div>
</div>

      </div>
  <div class="col-lg-3 mb-4">

      <div class="card">
 <a href="#"> <img src="{{asset('assets/images/products/3.jpg')}}" class="card-img-top" alt="..."></a>
  <div class="card-body">
       <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Nike Cap</a></h6>
    <h5 class="card-title text-center">1100</h5>
    
  </div>
  </div>  

      </div>
      <div class="col-lg-3 mb-4">

      <div class="card">
  <a href="#"><img src="{{asset('assets/images/products/4.jpg')}}" class="card-img-top" alt="..."></a>
  <div class="card-body">
       <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Wooden Chair</a></h6>
    <h5 class="card-title text-center">2000</h5>
    
  </div>
  </div>

      </div>
       <div class="col-lg-3">

      <div class="card">
  <a href="#"><img src="{{asset('assets/images/products/5.jpg')}}" class="card-img-top" alt="..."></a>
  <div class="card-body">
       <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Apple Watch</a></h6>
    <h5 class="card-title text-center">2500</h5>
    
  </div>
  </div>

      </div>
   <div class="col-lg-3 mb-4">

      <div class="card">
  <a href="#"><img src="{{asset('assets/images/products/6.jpg')}}" class="card-img-top" alt="..."></a>
  <div class="card-body">
       <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Women Shoes</a></h6>
    <h5 class="card-title text-center">1500</h5>
    
  </div>
  </div>

      </div>
      <div class="col-lg-3 mb-4">

      <div class="card">
  <a href="#"><img src="{{asset('assets/images/products/7.jpg')}}" class="card-img-top" alt="..."></a>
  <div class="card-body">
       <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">LED TV</a></h6>
    <h5 class="card-title text-center">25000</h5>
    
  </div>
  </div>

      </div>
      <div class="col-lg-3">

      <div class="card">
  <a href="#"><img src="{{asset('assets/images/products/8.jpg')}}" class="card-img-top" alt="..."></a>
  <div class="card-body">
       <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Washing Machine</a></h6>
    <h5 class="card-title text-center">1500</h5>
    
  </div>
  </div>

      </div>
      <div class="col-lg-3">

      <div class="card">
  <a href="#"><img src="{{asset('assets/images/products/9.jpg')}}" class="card-img-top" alt="..."></a>
  <div class="card-body">
       <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Women Bag</a></h6>
    <h5 class="card-title text-center">3000</h5>
    
  </div>
  </div>

      </div>
      <div class="col-lg-3">

      <div class="card">
  <a href="#"><img src="{{asset('assets/images/products/10.jpg')}}" class="card-img-top" alt="..."></a>
  <div class="card-body">
       <h6 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Laptop Bag</a></h6>
    <h5 class="card-title text-center">1500</h5>
    
  </div>
  </div>

      </div>


    </div>

  </div>
</section>


@endsection