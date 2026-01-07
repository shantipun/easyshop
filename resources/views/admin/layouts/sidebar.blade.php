<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            
                            <a class="nav-link" href="{{url('admin/index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                         
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-basket-shopping"></i></i></div> Manage Category
                                </a>
                                                    
                        <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('admin.add-category') }}">Add</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.categories') }}">View</a></li>
                    </ul>

                            </li>
                          
                             <a class="nav-link" href="{{url('admin/subcategory')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-users"></i></div>
                            Manage Subcategory 
                            </a>
                            <a class="nav-link" href="{{url('admin/brands')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-users"></i></div>
                            Manage Brands
                            </a>
                            
                              <a class="nav-link" href="{{url('admin/users')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-users"></i></div>
                            Manage users 
                            </a>
                             <a class="nav-link" href="{{ url('admin/vendors') }}">

                                <div class="sb-nav-link-icon"><i class="fa-solid fa-circle-user"></i></div>
                            Manage Vendors
                            </a>
                                                
                            <a class="nav-link" href="{{ url('admin/orders') }}">

                                <div class="sb-nav-link-icon"><i class="fa-solid fa-bag-shopping"></i></div>
                            Manage Orders
                            </a>
                             <a class="nav-link" href="{{ url('admin/products') }}">

                                <div class="sb-nav-link-icon"><i class="fa-solid fa-bag-shopping"></i></div>
                            Manage products
                            </a>
                             
                            
                           

                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Shanti
                    </div>
                </nav>
            </div>