@extends('admin.layouts.main')

@push('title')
<title>Add Brand - Admin</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mt-4">

            <!-- Page Header -->
            <div class="d-flex align-items-center mb-4">
                <h2 class="fw-bold">Add Brand</h2>
                <a href="{{ route('admin.brands') }}" class="btn btn-secondary btn-sm ms-auto">
                    <i class="fas fa-arrow-left me-1"></i> Back to Brands
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <!-- Validation Errors -->
            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Card Form -->
            <div class="card shadow-sm border-0 p-4">
                <h5 class="card-title mb-3">Brand Details</h5>

                <form action="{{ route('admin.brand.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">

                        <!-- Category & Subcategory Dropdown -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category → Subcategory</label>
                            <select name="subcategory_id" class="form-select form-select-lg" required>
                                <option value="">Select Category & Subcategory</option>
                                @foreach($subcategories as $sub)
                                    <option value="{{ $sub->id }}">
                                        {{ $sub->category->name }} → {{ $sub->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Brand Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Brand Name</label>
                            <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter brand name" required>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-12 mt-3">
                            <button class="btn btn-primary btn-lg">
                                <i class="fas fa-plus me-1"></i> Add Brand
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </main>

@endsection
