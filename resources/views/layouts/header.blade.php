<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @stack('title')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset ('assets/css/style.css')}}">
</head>
  <body>
   <nav class="navbar navbar-expand-lg theme-navbar">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}"> <h2 class="m-0 fw-bold fs-4">EasyShop</h2></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div>
         
      <form class="d-flex" role="search">
        <div class="input-group">
        <input class="form-control form-control-sm" style="width:350px" type="search" placeholder="Search for Products" aria-label="Search"/>
        <button class="btn btn-light text-secondary btn-sm" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
      </form>
    </div>
  <div class="d-flex align-items-center gap-3">
    <a href="{{ route('vendor.register') }}"  class="text-decoration-none text-light">Become a Seller</a>

   <a href="{{ route('cart.index') }}" class="position-relative theme-success-btn btn-sm text-light">
    <i class="fa fa-shopping-cart"></i>
    <span id="navbar-cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}
    </span>
    Cart
</a>


    <a href="{{route('register')}}"
       class="btn theme-orange-btn btn-sm text-light">
        <i class="fa-solid fa-user"></i> Login
    </a>
</div>
</nav>
<!--category  -->
<!-- Dynamic Category Navbar -->
<!-- Dynamic Category Navbar -->
<nav class="navbar navbar-expand-lg shadow p-3 bg-body-tertiary rounded">
  <div class="container-fluid">
    <div class="collapse navbar-collapse justify-content-center" id="navbarNavDropdown">
      <ul class="nav">
        @foreach($categories as $category)
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark"
             href="{{ url('category/'.$category->slug) }}"
             role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{ $category->name }}
          </a>

          <ul class="dropdown-menu">
            @forelse($category->subcategories as $subcategory)
            <li>
              <a class="dropdown-item"
                 href="{{ route('subcategory.products', [$category->slug, $subcategory->slug]) }}">
                 {{ $subcategory->name }}
              </a>
            </li>
            @empty
            <li>
              <span class="dropdown-item text-muted">No subcategories</span>
            </li>
            @endforelse
          </ul>
        </li>
        @endforeach
      </ul>
    </div>
  </div>
</nav>
