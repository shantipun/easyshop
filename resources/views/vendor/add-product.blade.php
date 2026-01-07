@extends('vendor.layouts.main')

@push('title')
<title>Add Product</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            @if(session('success'))
            <div class="alert alert-success mt-3">
                {{ session('success') }}
            </div>
            @endif

            <div class="card p-4 mt-4">
                <h4>Add Product</h4> 

                <form method="POST" action="{{ route('vendor.product.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row mt-3">

                        <!-- Product Image -->
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>

                        <!-- Product Name -->
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <!-- Price -->
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Price</label>
                            <input type="text" name="price" class="form-control" required>
                        </div>

                        <!-- Category -->
                        <div class="col-lg-6 mb-3">
                            <label>Category</label>
                            <select name="category" id="category" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Subcategory -->
                        <div class="col-lg-6 mb-3">
                            <label>Subcategory</label>
                            <select name="subcategory" id="subcategory" class="form-select" required>
                                <option value="">Select Subcategory</option>
                            </select>
                        </div>

                        <!-- Brand -->
                        <div class="col-lg-12 mb-3">
                            <label>Brand</label>
                            <select name="brand" id="brand" class="form-select" required>
                                <option value="">Select Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" required>
                        </div>

                        <!-- Description -->
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>

                        <!-- Submit -->
                        <div class="col-lg-3">
                            <button class="btn btn-primary btn-sm">Add Product</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </main>


{{-- jQuery --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Fetch subcategories dynamically
    $('#category').change(function () {
        let categoryId = $(this).val();
        $('#subcategory').html('<option>Loading...</option>');

        if (categoryId) {
            $.get('/get-subcategories/' + categoryId, function (data) {
                let options = '<option value="">Select Subcategory</option>';
                data.forEach(function (sub) {
                    options += `<option value="${sub.id}">${sub.name}</option>`;
                });
                $('#subcategory').html(options);
            });
        } else {
            $('#subcategory').html('<option value="">Select Subcategory</option>');
        }
    });
</script>

@endsection
