@extends('admin.layouts.main')

@push('title')
<title>Edit Brand</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mt-4">

            <!-- Page Header -->
            <div class="d-flex align-items-center mb-4">
                <h2 class="fw-bold">Edit Brand</h2>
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

            <!-- Card Form -->
            <div class="card shadow-sm border-0 p-4">
                <h5 class="card-title mb-3">Brand Details</h5>

                <form method="POST" action="{{ route('admin.brand.update', $brand->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <!-- Brand Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Brand Name</label>
                            <input type="text" name="name" class="form-control form-control-lg" 
                                   value="{{ old('name', $brand->name) }}" required>
                        </div>

                        <!-- Category (readonly) -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category</label>
                            <input type="text" class="form-control form-control-lg" 
                                   value="{{ $brand->subcategory->category->name ?? 'N/A' }}" readonly>
                        </div>

                        <!-- Subcategory -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Subcategory</label>
                            <select name="subcategory_id" class="form-select form-select-lg" required>
                                <option value="">Select Subcategory</option>
                                @foreach($subcategories as $subcategory)
                                    <option value="{{ $subcategory->id }}" 
                                        {{ $brand->subcategory_id == $subcategory->id ? 'selected' : '' }}>
                                        {{ $subcategory->name }} 
                                        <span class="text-muted">({{ $subcategory->category->name ?? 'N/A' }})</span>
                                    </option>
                                @endforeach
                            </select>
                        </div>

                      

                        <!-- Submit -->
                        <div class="col-12 mt-3">
                            <button class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-1"></i> Update Brand
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </main>

@endsection
