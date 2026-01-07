@extends('admin.layouts.main')

@push('title')
<title>Edit Subcategory - Admin</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mt-4">

            <!-- Page Header -->
            <div class="d-flex align-items-center mb-4">
                <h2 class="fw-bold">Edit Subcategory</h2>
                <a href="{{ route('admin.subcategories') }}" class="btn btn-secondary btn-sm ms-auto">
                    <i class="fas fa-arrow-left me-1"></i> Back to Subcategories
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <!-- Edit Subcategory Card -->
            <div class="card shadow-sm border-0 p-4">
                <h5 class="card-title mb-4">Edit Subcategory</h5>

                <form method="POST" action="{{ route('admin.subcategory.update', $subcategory->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 align-items-end">

                        <!-- Category -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category_id" class="form-select form-select-lg" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ $subcategory->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Subcategory Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Subcategory Name</label>
                            <input type="text" name="name" class="form-control form-control-lg" 
                                   value="{{ old('name', $subcategory->name) }}" required>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-md-3 d-grid mt-3">
                            <button class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-1"></i> Update Subcategory
                            </button>
                        </div>

                    </div>
                </form>
            </div>

        </div>
    </main>

@endsection
