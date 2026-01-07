@extends('admin.layouts.main')
@push('title')
<title>Dashboard -Admin</title>
@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                    
             <div class="card p-4 mt-5">
                <div class="row">
                    <div class="col-xl-10 col-md-9">
                        <h4>Edit Category</h4>
                        <form action="{{ route('category.update', $category->id) }}" method="POST" class="mt-3">
                            @csrf
                            @method('PUT') <!-- important for update -->
                            <div class="mb-3">
                                <label class="form-label">Category Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Commission (%)</label>
                                <input type="number" name="commission" class="form-control" value="{{ old('commission', $category->commission) }}" required>
                                @error('commission')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button class="btn btn-primary btn-sm">Update Category</button>
                        </form>
                    </div>
                </div>
            </div>
         
                                    
                    </div>
                </main>
                

    @endsection
