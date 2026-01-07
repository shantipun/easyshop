@extends('admin.layouts.main')
@push('title')
<title>Dashboard -admin</title>
@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
              
                        <div class="row my-5">
                <div class="col-xl-12 col-md-12">
                    <div class="d-flex">
                        <h4>Users</h4>
                        <div class="ms-auto">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-dark btn-sm text-decoration-none">View All</a>
                        </div>
                    </div>
                    <div class="mt-3">
                        <table class="table" id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th scope="col">S.N</th>
                                    <th scope="col">Customer Name</th>
                                   
                                    <th scope="col">Email</th>
                                    <th scope="col">Address</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                 
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->address ?? '-' }}</td>
                                    <td>
                                        @if($user->status)
                                            <span class="badge rounded-pill text-bg-success">Unblock</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-danger">Block</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->status)
                                            <a href="{{ route('admin.users.block', $user->id) }}" class="btn btn-danger btn-sm"><i class="fa-solid fa-ban"></i></a>
                                        @else
                                            <a href="{{ route('admin.users.unblock', $user->id) }}" class="btn btn-success btn-sm"><i class="fa-solid fa-unlock"></i></a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
                                    
                    </div>
                </main>
                

    @endsection
