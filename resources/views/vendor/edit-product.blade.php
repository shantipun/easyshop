@extends('vendor.layouts.main')

@push('title')
<title>Edit Product</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            <div class="card p-4 mt-5">
                <h4>Edit Product</h4>

                <form action="{{ route('vendor.product.update', $product->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mt-3">

                        {{-- IMAGE --}}
                        <div class="col-lg-12 mb-3 text-center">
                            @if($product->image && file_exists(public_path('uploads/products/'.$product->image)))
                            <img src="{{ asset('uploads/products/'.$product->image) }}"
                                 style="width:150px"
                                 class="rounded-circle mb-3" alt="Product Image">
                            @else
                            <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Product Image">
                            @endif

                            <div>
                                <label class="btn btn-dark btn-sm">
                                    Choose Image
                                    <input type="file" name="image" class="d-none">
                                </label>
                            </div>
                        </div>

                        {{-- NAME --}}
                        <div class="col-lg-6 mb-3">
                            <label>Product Name</label>
                            <input type="text" name="name"
                                   value="{{ old('name', $product->name) }}"
                                   class="form-control" required>
                        </div>

                        {{-- PRICE --}}
                        <div class="col-lg-6 mb-3">
                            <label>Price</label>
                            <input type="text" name="price"
                                   value="{{ old('price', $product->price) }}"
                                   class="form-control" required>
                        </div>

                        {{-- CATEGORY --}}
                        <div class="col-lg-4 mb-3">
                            <label>Category</label>
                            <select name="category" id="category" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- SUBCATEGORY --}}
                        <div class="col-lg-4 mb-3">
                            <label>Subcategory</label>
                            <select name="subcategory" id="subcategory" class="form-select" required>
                                <option value="">Select Subcategory</option>
                                @foreach($subcategories as $sub)
                                    <option value="{{ $sub->id }}"
                                        {{ $product->subcategory_id == $sub->id ? 'selected' : '' }}>
                                        {{ $sub->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- BRAND --}}
                        <div class="col-lg-4 mb-3">
                            <label>Brand</label>
                            <select name="brand" id="brand" class="form-select" required>
                                <option value="">Select Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- QUANTITY --}}
                        <div class="col-lg-6 mb-3">
                            <label>Quantity</label>
                            <input type="number" name="quantity"
                                   value="{{ old('quantity', $product->quantity) }}"
                                   class="form-control" required>
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="col-lg-6 mb-3">
                            <label>Description</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="3">{{ old('description', $product->description) }}</textarea>
                        </div>

                        {{-- BUTTON --}}
                        <div class="col-lg-3">
                            <button class="btn btn-primary btn-sm">
                                Update Product
                            </button>
                        </div>

                    </div>
                </form>
            </div>

        </div>
    </main>

{{-- jQuery for dynamic subcategory based on category --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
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
