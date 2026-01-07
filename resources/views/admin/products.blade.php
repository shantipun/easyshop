@extends('admin.layouts.main')

@push('title')
<title>Dashboard - Admin Products</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            
            <div class="row my-5">
                <div class="col-xl-12 col-md-12">
                    <div class="d-flex">
                        <h4>Products</h4>
                        <div class="ms-auto">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-dark btn-sm text-decoration-none">View All</a>
                        </div>
                    </div>

                    <div class="mt-3">
                        <table id="datatablesSimple" class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Vendor</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('uploads/products/'.$product->image) }}" style="width:75px;" class="rounded-circle me-3" alt="{{ $product->name }}">
                                            <span>{{ $product->name }}</span>
                                        </div>
                                    </td>
                                    <td>रु. {{ $product->price }}</td>
                                    <td>{{ $product->category->name ?? '-' }}</td>
                                    <td>{{ $product->subcategory->name ?? '-' }}</td>
                                    <td>{{ $product->vendor->name ?? '-' }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>
                                        @if($product->status)
                                            <span class="badge rounded-pill text-bg-success">Active</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </main>
@endsection
