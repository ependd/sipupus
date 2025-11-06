<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>SIPUPUS</title>
        <link rel="icon" type="image/png" href="{{ asset('storage/images/logo_sipupus.ico') }}">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="/css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

        {{-- =============================================== --}}
        {{-- KODE INI WAJIB DITAMBAHKAN (Untuk CSS Cetak) --}}
        {{-- =============================================== --}}
        @yield('styles')
        
    </head>
    <body class="sb-nav-fixed">
        
        {{-- Navbar Atas --}}
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-primary">
            <a class="navbar-brand ps-3" href="">SIPUPUS</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <div class="d-none d-md-inline-block mx-auto my-2 my-md-0 text-white fw-bold">
            Sistem Informasi Pengelolaan Unit Perpustakaan Sekolah
            </div>

            {{-- Dropdown Pengguna (Settings & Logout) --}}
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @auth
                            @if(Auth::user()->profile_picture_path)
                                <img src="{{ asset('storage/' . Auth::user()->profile_picture_path) }}" 
                                     alt="{{ Auth::user()->name }}" 
                                     style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;">
                            @else
                                <i class="fas fa-user fa-fw"></i>
                            @endif
                        @endauth
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Pengaturan</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    Keluar
                                </a>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                
                {{-- Sidebar --}}
                <nav class="sb-sidenav accordion sb-sidenav-primary" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            
                            <div class="sb-sidenav-menu-heading">Utama</div>
                            <a class="nav-link" href="{{route ('guest.index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-address-book"></i></div>
                                Buku Tamu
                            </a>
                            <a class="nav-link" href="{{route ('student.index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-user-group"></i></div>
                                Data Anggota
                            </a>
                            <a class="nav-link" href="{{ route('loans.index') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-hand-holding-hand"></i></div>
                                Peminjaman
                            </a>

                            <div class="sb-sidenav-menu-heading">Menu</div>
                            
                            @can('access-admin-features')
                            <a class="nav-link" href="{{route ('users.index')}}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-user-shield"></i></div>
                                    Akses Pengelola
                                </a>
                            @endcan
                            
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                Buku
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link" href="{{ route('books.index') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                                        Daftar Buku
                                    </a>
                                    
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseDataMaster" aria-expanded="false" aria-controls="pagesCollapseDataMaster">
                                        <div class="sb-nav-link-icon"><i class="fas fa-key"></i></div>
                                        Data Master
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseDataMaster" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="{{route ('categories.index')}}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-list"></i></div>    
                                                Kategori
                                            </a>
                                            <a class="nav-link" href="{{route ('publishers.index')}}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-building-user"></i></div>    
                                                Penerbit
                                            </a>
                                            <a class="nav-link" href="{{route ('authors.index')}}">
                                                <div class="sb-nav-link-icon"><i class="fas fa-user-pen"></i></div>    
                                                Penulis
                                            </a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>
                            
                            @can('access-admin-features')
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLaporan" aria-expanded="false" aria-controls="collapseLaporan">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-lines"></i></div>
                                Laporan
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLaporan" aria-labelledby="headingLaporan" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="{{ route('reports.books') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-file-invoice"></i></div>
                                        Lap. Buku
                                    </a>
                                    <a class="nav-link" href="{{ route('reports.members') }}">
                                        <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                        Lap. Anggota
                                    </a>
                                </nav>
                            </div>
                            @endcan
                            
                            @can('access-admin-features')
                                <a class="nav-link" href="{{ route('settings.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-cog"></i></div>
                                    Pengaturan
                                </a>
                            @endcan
                            
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Masuk sebagai :</div>
                        @auth
                            {{ auth()->user()->name }}
                        @else
                            Guest
                        @endauth
                    </div>
                </nav>
            </div>
            
            {{-- Konten Utama --}}
            <div id="layoutSidenav_content">
                <main>
                    @yield('content')
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; SIPUPUS 2025</div>
                            <div>
                                <a href="{{route('terms')}}">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        
        {{-- Scripts --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
        <script src="/js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="/assets/demo/chart-area-demo.js"></script>
        <script src="/assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="/js/datatables-simple-demo.js"></script>
        @yield('scripts') 
    </body>
</html>