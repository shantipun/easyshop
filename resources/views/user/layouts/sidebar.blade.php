<div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            
                            <a class="nav-link" href="{{route('user.index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                           
                            <a class="nav-link" href="{{route('user.history')}}">
                                <div class="sb-nav-link-icon"><i class="fa-regular fa-clock"></i></div>
                            Order History
                            </a>
                            
                            <a class="nav-link" href="{{ route('user.settings') }}">
    <div class="sb-nav-link-icon"><i class="fa-solid fa-gear"></i></div>
    Settings
</a>

                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Shanti
                    </div>
                </nav>
            </div>