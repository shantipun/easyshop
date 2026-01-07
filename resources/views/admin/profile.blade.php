@extends('admin.layouts.main')
@push('title')
<title>Profile</title>
@endpush

@section('content')

<div id="layoutSidenav_content">
    <main>
        <div class="container p-4">
            <div class="card p-4">
            <div class="row ">
                <div class="col-xl-9 col-md-9">
                     <h4>Basic Information</h4>
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Business Name </label>
                            <input type="text" class="form-control" placeholder="Shanti.pvt.ltd">

                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" placeholder="shanti">

                        </div>
                       <div class="col-lg-12 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="Shanti@gmail.com">

                        </div>
                           <div class="col-lg-12 mb-3">
                            <label class="form-label">Phone number</label>
                            <input type="number" class="form-control" placeholder="+977">

                        </div>
                    </div>
                        </div>
                        <div class="col-xl-3 col-md-5 mt-5 ">
                        <div class="text center">
                            <img src="{{asset('dashboard/assets/img/review/user.png')}}" style="width:150px" alt="">
                            <div class="mt-3">
                    <label for="images"class="form-label btn btn-primary">Choose images</label>
                    <input type="file" class="form-control d-none" id="images">

                    </div>
                   </div>
                </div>
            </div>

            </div>
            <div class="card p-4 mt-5">
            <div class="row ">
                <div class="col-xl-10 col-md-9">
                     <h4>Business Information</h4>
                    <div class="row mt-3">
                    <div class="col-lg-12 mb-3">
                        <label for="#">Business Type</label>
                        <select class="form-select " aria-label="Default select example">
                            <option selected>Select Business Type</option>
                            <option value="1">Sole Proprietor</option>
                            <option value="2">Partnership</option>
                            <option value="3">Corporation</option>
                        </select>
                        
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">GST No.</label>
                            <input type="text" class="form-control" placeholder="$4445">

                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Business Category</label>
                            <input type="text" class="form-control" placeholder="Deal in clothes">

                        </div>
                       

                    </div>
                        </div>
                        
            </div>
            
            </div>

            <div class="card p-4 mt-5">
            <div class="row ">
                <div class="col-xl-10 col-md-9">
                     <h4>Payment Information</h4>
                    
                    <div class="row mt-3">
                         <div class="col-lg-6 mb-3">
                            <label class="form-label">Bank Accounts</label>
                            <input type="text" class="form-control" placeholder="012345434567">

                        </div>
                       
                    <div class="col-lg-6 mb-3">
                        <label for="#">Prefer Payment Method</label>
                        <select class="form-select " aria-label="Default select example">
                            <option selected>Select payment methods</option>
                            <option value="1">Paypel</option>
                            <option value="2">Bank Transfer</option>
                            <option value="3">E-sewa</option>
                        </select>
                        
                        </div>
                       
                       
                       
                       <div class="col-lg-3">
                         <button class="btn btn-primary btn-sm">Save Changes</button>
                       </div>
                       

                    </div>
                        </div>
                        
            </div>
            
            </div>

        </div>
    </main>



@endsection



