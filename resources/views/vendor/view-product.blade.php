@extends('vendor.layouts.main')

@push('title')
<title>Dashboard - Vendor</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            <div class="row my-5">
                <div class="col-xl-12 col-md-12">
                    <div class="d-flex align-items-center mb-3">
                        <h4>View Products</h4>
                        <div class="ms-auto">
                            <a href="{{ route('vendor.product.create') }}" class="btn btn-dark btn-sm text-decoration-none">
                                Add Product
                            </a>
                        </div>
                    </div>

                    <div class="mt-3">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Brand</th>
                                    <th>Quantity</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($product->image && file_exists(public_path('uploads/products/'.$product->image)))
                                            <img src="{{ asset('uploads/products/'.$product->image) }}"
                                                style="width:75px;height:75px" class="rounded-circle" alt="">
                                            @else
                                            <img src="https://via.placeholder.com/75" class="rounded-circle" alt="">
                                            @endif
                                            <div class="ps-3">{{ $product->name }}</div>
                                        </div>
                                    </td>
                                    <td>रु. {{ number_format($product->price, 2) }}</td>
                                    <td>{{ $product->category->name ?? '-' }}</td>
                                    <td>{{ $product->subcategory->name ?? '-' }}</td>
                                    <td>{{ $product->brand->name ?? '-' }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ $product->description }}</td>
                                    <td>
                                        <a href="{{ route('vendor.product.edit', $product->id) }}" class="btn btn-primary btn-sm mb-1">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('vendor.product.destroy', $product->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-danger">
                                        No products added yet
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
