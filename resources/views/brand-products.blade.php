@extends('layouts.main')

@section('content')
<div class="container my-5">
    <h2>{{ $category->name }} > {{ $subcategory->name }} > {{ $brand->name }}</h2>

    <h4>Products</h4>
    @if($products->count() > 0)
        <div class="row">
            @foreach($products as $product)
                <div class="col-lg-3 mb-3">
                    <div class="card">
                        <a href="{{ route('product.detail', $product->id) }}">
                            <img src="{{ asset('uploads/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                        </a>
                        <div class="card-body text-center">
                            <h6>{{ $product->name }}</h6>
                            <h5>रु.{{ $product->price }}</h5>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">No products found for this brand.</p>
    @endif
</div>
@endsection
