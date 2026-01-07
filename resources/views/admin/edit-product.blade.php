@extends('admin.layouts.main')
@push('title')
<title>Dashboard -Admin</title>
@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                    
            <div class="card p-4 mt-5">
            <div class="row ">
                <div class="col-xl-10 col-md-9">
                     <h4>Edit Products</h4>
                    <div class="row mt-3">
                    <div class="col-lg-12 mb-3 ">
                        
                       
                        <img src="{{asset('dashboard/assets/img/products/1.jpg')}}" style="width:150px" alt="" class="rounded-circle">
                        <div class="mt-3">
                            <label for="image" class="form-label btn btn-dark">choose Images</label>
                            <input type="file" class="form-control d-none" id="images">
                        </div>
                      
                       
                        
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" value="Mobile">

                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Price</label>
                            <input type="text" class="form-control" value=" रु.200">

                        </div>
                        <div class="col-lg-12 mb-3">
                        <label >Category</label>
                        <select class="form-select " aria-label="Default select example">
                            <option >Select your category</option>
                            <option selected value="1">Electronics</option>
                            <option value="2">Grocery</option>
                            <option value="3">Furniture</option>
                           
                        </select>
                            

                        </div>
                       <div class="col-lg-6 mb-3">
                            <label class="form-label">Quentity</label>
                            <input type="email" class="form-control" value="15 pices">

                        </div>
                           <div class="col-lg-6 mb-3">
                            <label class="form-label">Product description</label>
                              <textarea class="form-control" placeholder="Fill product description" id="floatingTextarea">It is good for all people.</textarea>


                        </div>
                          

                       <div class="col-lg-3">
                         <button class="btn btn-primary btn-sm">Edit product</button>
                       </div>
                    </div>
                        </div>
                        
            </div>
            
            </div>

                                    
                    </div>
                </main>
                

    @endsection
