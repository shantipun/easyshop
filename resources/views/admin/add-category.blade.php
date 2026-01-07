@extends('admin.layouts.main')

@push('title')
<title>Add Category - Vendorr</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            <div class="card p-4 mt-5">
                <div class="row">
                    <div class="col-xl-10 col-md-9">

                        <h4>Add Category</h4>

                        {{-- Success Message --}}
                        @if(session('success'))
                            <div class="alert alert-success mt-3">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('admin.category.store') }}" method="POST">
                            @csrf

                            <div class="row mt-3">

                                {{-- Category Name --}}
                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Category Name</label>
                                    <input 
                                        type="text" 
                                        name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Electronics"
                                        value="{{ old('name') }}"
                                    >
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Commission --}}
                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Commission (%)</label>
                                    <input 
                                        type="number" 
                                        name="commission"
                                        class="form-control @error('commission') is-invalid @enderror"
                                        placeholder="20"
                                        value="{{ old('commission') }}"
                                    >
                                    @error('commission')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-lg-3">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Add Category
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </main>
</div>
@endsection
