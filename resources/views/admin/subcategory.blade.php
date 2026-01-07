@extends('admin.layouts.main')

@push('title')
<title>Manage Subcategories - Admin</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 mt-4">

            <h2 class="fw-bold mb-3">Manage Subcategories</h2>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Add Subcategory --}}
            <div class="card shadow-sm border-0 p-4 mb-4">
                <h5 class="mb-3">Add New Subcategory</h5>
                <form method="POST" action="{{ route('admin.subcategory.store') }}">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Subcategory Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter subcategory name" required>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button class="btn btn-primary">Add</button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Subcategory List --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    All Subcategories
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Category</th>
                                <th>Subcategory</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subcategories as $sub)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $sub->category->name ?? '—' }}</td>
                                    <td>{{ $sub->name }}</td>
                                    <td>
                                        <a href="{{ route('admin.subcategory.edit', $sub->id) }}" class="btn btn-warning btn-sm me-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.subcategory.destroy', $sub->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this subcategory?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No subcategories found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

@endsection
