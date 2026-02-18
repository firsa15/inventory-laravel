<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventory Barang')</title>

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Navbar Fixed */
        .sb-topnav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 56px;
            z-index: 1039;
        }

        /* Sidebar & Content - DESKTOP */
        .sb-nav-fixed #layoutSidenav {
            display: flex;
        }

        .sb-nav-fixed #layoutSidenav #layoutSidenav_nav {
            position: fixed;
            top: 56px;
            left: 0;
            width: 225px;
            height: calc(100vh - 56px);
            z-index: 1038;
            background: #212529;
            overflow-y: auto;
        }

        .sb-nav-fixed #layoutSidenav #layoutSidenav_content {
            margin-left: 225px;
            margin-top: 56px;
            width: calc(100% - 225px);
        }

        /* Sidebar Nav Links */
        .sb-sidenav .nav {
            display: flex;
            flex-direction: column;
            padding: 0;
            margin: 0;
        }

        .sb-sidenav .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.7) !important;
            text-decoration: none;
            font-style: normal !important;
            font-size: 14px;
            transition: all 0.2s;
        }

        .sb-sidenav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff !important;
        }

        .sb-sidenav .nav-link.active {
            background-color: #495057 !important;
            color: #fff !important;
        }

        .sb-sidenav .sb-nav-link-icon {
            margin-right: 10px;
            font-style: normal;
            width: 20px;
            text-align: center;
        }

        .sb-sidenav .sb-nav-link-icon i {
            font-style: normal !important;
        }
        /* Burger Menu - Hitam */
        #sidebarToggle {
            color: #f1f8ff !important;
        }

        #sidebarToggle:hover {
            color: #504646 !important;
        }


        /* ========== RESPONSIVE MOBILE ========== */
        @media (max-width: 768px) {
            /* Force sidebar hidden di mobile */
            #layoutSidenav_nav {
                position: fixed !important;
                top: 56px !important;
                left: -100% !important;
                width: 80% !important;
                max-width: 300px !important;
                height: calc(100vh - 56px) !important;
                z-index: 1040 !important;
                transition: left 0.3s ease !important;
                background: #212529 !important;
            }

            /* Sidebar show state */
            #layoutSidenav_nav.show {
                left: 0 !important;
            }

            /* Content full width */
            #layoutSidenav_content {
                margin-left: 0 !important;
                margin-top: 56px !important;
                width: 100% !important;
            }

            /* Overlay backdrop */
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.6);
                z-index: 1039;
            }

            .sidebar-overlay.show {
                display: block;
            }

            /* Table & Form responsive */
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .form-control {
                font-size: 16px;
            }

            .btn {
                padding: 8px 12px;
                font-size: 14px;
            }

            h1 {
                font-size: 24px;
            }

            .card-body {
                padding: 15px;
            }

            /* Touch targets */
            .nav-link {
                padding: 14px 20px;
                font-size: 15px;
            }

            .nav-link i {
                font-size: 18px;
            }
        }

        /* Tablet */
        @media (max-width: 992px) and (min-width: 769px) {
            #layoutSidenav_nav {
                width: 220px;
            }

            #layoutSidenav_content {
                margin-left: 220px;
                width: calc(100% - 220px);
            }
        }
    </style>

    @stack('styles')
</head>
<body class="sb-nav-fixed">
    <!-- Top Navbar -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="{{ route('stock.index') }}">Inventory Barang</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Right Side -->
        <ul class="navbar-nav ms-auto me-3">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user"></i> {{ Auth::user()->email }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <!-- Sidebar -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <!-- Dashboard Menu -->
                        <a class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>

                        <a class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}" href="{{ route('stock.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                            Stock Barang
                        </a>

                        <a class="nav-link {{ request()->routeIs('masuk.*') ? 'active' : '' }}" href="{{ route('masuk.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-sign-in-alt"></i></div>
                            Barang Masuk
                        </a>

                        <a class="nav-link {{ request()->routeIs('keluar.*') ? 'active' : '' }}" href="{{ route('keluar.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                            Barang Keluar
                        </a>

                        <a class="nav-link {{ request()->routeIs('export.*') ? 'active' : '' }}" href="{{ route('export.page') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-download"></i></div>
                            Export Laporan
                        </a>

                        <a class="nav-link {{ request()->routeIs('chatbot.*') ? 'active' : '' }}" href="{{ route('chatbot.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-robot"></i></div>
                            Chatbot
                        </a>

                        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                            Kelola Admin
                        </a>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Inventory Barang {{ date('Y') }}</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>

    @stack('scripts')

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('layoutSidenav_nav');
        const body = document.body;

        // Buat overlay
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        body.appendChild(overlay);

        // Toggle sidebar
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();

                if (window.innerWidth <= 768) {
                    // Mobile: Toggle sidebar slide
                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('show');
                } else {
                    // Desktop: Original behavior
                    body.classList.toggle('sb-sidenav-toggled');
                    localStorage.setItem('sb|sidebar-toggle', body.classList.contains('sb-sidenav-toggled'));
                }
            });
        }

        // Close sidebar ketika click overlay
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });

        // Close sidebar ketika click menu (mobile)
        const sidebarLinks = sidebar.querySelectorAll('.nav-link');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    setTimeout(function() {
                        sidebar.classList.remove('show');
                        overlay.classList.remove('show');
                    }, 200);
                }
            });
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        });

        // Initialize DataTables
        const datatablesSimple = document.getElementById('datatablesSimple');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }
    });
    </script>

</body>
</html>
