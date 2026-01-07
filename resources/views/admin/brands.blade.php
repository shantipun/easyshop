@extends('admin.layouts.main')

@push('title')
<title>Admin - Brands</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            
            <div class="d-flex mt-4 mb-3">
                <h4>Brands</h4>
                <div class="ms-auto">
                    <a href="{{ route('admin.brand.create') }}" class="btn btn-dark btn-sm">Add Brand</a>
                </div>
            </div>

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <div class="card p-4">
                <table class="table" id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Brand Name</th>
                            <th>Subcategory</th>
                            <th>Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($brands as $index => $brand)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $brand->name }}</td>
                            <td>{{ $brand->subcategory->name ?? 'N/A' }}</td>
                            <td>{{ $brand->subcategory->category->name ?? 'N/A' }}</td>
                            <td>
                                <!-- Edit -->
                                <a href="{{ route('admin.brand.edit', $brand->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('admin.brand.destroy', $brand->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        @if($brands->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center">No brands found.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </main>


@push('scripts')
<script>
    // Optional: initialize datatables
    $(document).ready(function() {
        $('#datatablesSimple').DataTable();
    });
</script>
@endpush

@endsection
