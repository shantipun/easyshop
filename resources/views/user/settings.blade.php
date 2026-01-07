@extends('user.layouts.main')

@push('title')
<title>Account Settings</title>
@endpush

@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container p-4">
            <div class="card p-4">
                <div class="row">
                    <!-- Account Form -->
                    <div class="col-xl-9 col-md-9">
                        <h4>Account Settings</h4>

                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('user.profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" 
                                        value="{{ old('name', $user->name) }}">
                                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" 
                                        value="{{ old('email', $user->email) }}">
                                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control" 
                                        value="{{ old('address', $user->address) }}">
                                    @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Password (leave blank to keep current)</label>
                                    <input type="password" name="password" class="form-control">
                                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control">
                                </div>

                                <div class="col-lg-3">
                                    <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
