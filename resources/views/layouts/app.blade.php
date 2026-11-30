<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Warung Kaos Inventory</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
            color: #1e293b;
        }
        
        .wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* Left Sidebar Styles - Dark Navy (#0F172A) */
        #sidebar {
            width: 260px;
            min-width: 260px;
            background-color: #0f172a; /* Dark Navy / Slate */
            color: #94a3b8;
            transition: margin-left 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 1045;
            padding: 24px 16px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        #sidebar.collapsed {
            margin-left: -260px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            padding: 4px 8px 24px 8px;
            margin-bottom: 8px;
        }

        .sidebar-brand-icon {
            width: 38px;
            height: 38px;
            background-color: #2563eb;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-right: 12px;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        }

        .sidebar-brand-text {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: -0.01em;
        }

        #sidebar ul.components {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        #sidebar ul li a {
            padding: 12px 16px;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 6px;
            transition: all 0.2s ease-in-out;
        }

        #sidebar ul li a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.06);
        }

        /* Active Menu Item - Rounded Vibrant Blue Button */
        #sidebar ul li a.active {
            color: #ffffff;
            background-color: #2563eb;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        #sidebar ul li a i {
            width: 22px;
            font-size: 1.05rem;
            margin-right: 12px;
        }

        .sidebar-divider {
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
            margin: 16px 8px;
        }

        /* Logout Link Style */
        .logout-btn-link {
            padding: 12px 16px;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 10px;
            background: transparent;
            border: none;
            width: 100%;
            transition: all 0.2s ease-in-out;
        }

        .logout-btn-link:hover {
            color: #ef4444;
            background-color: rgba(239, 68, 68, 0.1);
        }

        .logout-btn-link i {
            width: 22px;
            font-size: 1.05rem;
            margin-right: 12px;
        }

        /* Main Content Area */
        #content {
            width: 100%;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            transition: all 0.3s ease-in-out;
            background-color: #f8fafc;
        }

        .top-navbar {
            padding: 16px 32px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            border: 1px solid #e2e8f0;
        }

        /* Mobile Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(2px);
            z-index: 1040;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }

        @media (max-width: 767.98px) {
            #sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                margin-left: -260px;
                z-index: 1050;
                box-shadow: none;
            }

            #sidebar.show {
                margin-left: 0;
                box-shadow: 4px 0 25px rgba(0, 0, 0, 0.3);
            }

            .top-navbar {
                padding: 12px 16px;
            }
        }
    </style>
</head>
<body>

    <!-- Overlay Backdrop for Mobile Sidebar -->
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="wrapper">
        
        <!-- Left Sidebar Navigation -->
        <nav id="sidebar">
            <div>
                <!-- Brand Header -->
                <div class="sidebar-brand d-flex align-items-center justify-content-between">
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none flex-grow-1">
                        <img src="{{ asset('images/logo.png') }}" alt="Warung Kaos" style="height: 33px; width: auto; max-width: 70px; object-fit: contain; filter: brightness(0) invert(1);">
                        <span class="sidebar-brand-text text-white fw-bold ms-3" style="font-size: 1.05rem; line-height: 1.2; letter-spacing: -0.01em; margin-left: 12px;">Warung Kaos Inventory</span>
                    </a>
                    <button type="button" id="sidebarCloseMobile" class="btn text-white-50 p-1 d-md-none border-0 ms-2" aria-label="Tutup Menu Sidebar">
                        <i class="fa-solid fa-xmark fs-4"></i>
                    </button>
                </div>

                <!-- Nav Links -->
                <ul class="list-unstyled components">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-gauge-high"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-box"></i> Data Produk
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('stock_ins.index') }}" class="{{ request()->routeIs('stock_ins.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-download"></i> Stok Masuk
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('stock_outs.index') }}" class="{{ request()->routeIs('stock_outs.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-upload"></i> Stok Keluar
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.index') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-lines"></i> Laporan Inventory
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('reports.laba_rugi') }}" class="{{ request()->routeIs('reports.laba_rugi') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-line"></i> Laporan Laba Rugi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admins.index') }}" class="{{ request()->routeIs('admins.*') ? 'active' : '' }}">
                            <i class="fa-regular fa-user"></i> Kelola Admin
                        </a>
                    </li>
                </ul>

                <div class="sidebar-divider"></div>

                <!-- Logout Button -->
                <button type="button" class="logout-btn-link" data-bs-toggle="modal" data-bs-target="#logoutConfirmModal">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                </button>
            </div>
        </nav>

        <!-- Main Content Area -->
        <div id="content">
            
            <!-- Top Header Bar with Toggle Button & Date Badge (No profile/notifications) -->
            <div class="top-navbar d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <button type="button" id="sidebarCollapse" class="btn btn-light border-0 me-3 text-secondary p-2" title="Buka/Tutup Menu" style="border-radius: 8px;">
                        <i class="fa-solid fa-bars fs-5"></i>
                    </button>
                </div>
                <!-- Date Pill Badge -->
                <div class="btn btn-light border btn-sm text-secondary px-3 py-1.5 rounded-3 fw-medium" style="background-color: #ffffff; border-color: #e2e8f0 !important; cursor: default;">
                    <i class="fa-regular fa-calendar me-2"></i>{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}
                </div>
            </div>

            <!-- Page Content Body -->
            <div class="px-4 py-4 flex-grow-1">
                
                <!-- Flash Alert Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="bg-white border-top py-3 text-secondary small mt-auto">
                <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
                    <div>
                        &copy; {{ date('Y') }} Warung Kaos. All rights reserved.
                    </div>
                    <div>
                        Versi 1.0.0
                    </div>
                </div>
            </footer>
        </div>

    </div>

    <!-- Modal Konfirmasi Logout -->
    <div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
                <div class="p-3 text-end pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup" style="font-size: 0.8rem;"></button>
                </div>
                <div class="px-4 pb-4 pt-1 text-center">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; background-color: #fee2e2; border-radius: 50%;">
                        <i class="fa-solid fa-arrow-right-from-bracket" style="font-size: 1.75rem; color: #ef4444;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2" style="font-size: 1.35rem;" id="logoutConfirmModalLabel">Konfirmasi Logout</h4>
                    <p class="text-secondary small mb-0" style="font-size: 0.95rem;">
                        Apakah Anda yakin ingin keluar dari sistem Warung Kaos Inventory?
                    </p>
                </div>
                <div class="p-3 px-4 bg-light border-top d-flex align-items-center justify-content-between gap-2" style="background-color: #f8fafc !important; border-color: #f1f5f9 !important;">
                    <button type="button" class="btn btn-white bg-white border text-dark w-50 py-2 fw-semibold" data-bs-dismiss="modal" style="border-radius: 8px; border-color: #e2e8f0 !important; font-size: 0.9rem;">
                        Batal
                    </button>
                    <form action="{{ route('logout') }}" method="POST" class="w-50 m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger text-white w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px; background-color: #ef4444; border: none; font-size: 0.9rem;">
                            <i class="fa-solid fa-arrow-right-from-bracket" style="font-size: 0.85rem;"></i>
                            <span>Ya, Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarCollapse');
            const closeMobileBtn = document.getElementById('sidebarCloseMobile');
            const overlay = document.getElementById('sidebarOverlay');

            function isMobile() {
                return window.innerWidth < 768;
            }

            // Restore sidebar state from localStorage for Desktop view
            if (!isMobile()) {
                if (localStorage.getItem('sidebar_collapsed') === 'true') {
                    sidebar.classList.add('collapsed');
                }
            } else {
                sidebar.classList.remove('collapsed', 'show');
            }

            function openMobileSidebar() {
                sidebar.classList.add('show');
                if (overlay) overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeMobileSidebar() {
                sidebar.classList.remove('show');
                if (overlay) overlay.classList.remove('show');
                document.body.style.overflow = '';
            }

            function toggleSidebar() {
                if (isMobile()) {
                    if (sidebar.classList.contains('show')) {
                        closeMobileSidebar();
                    } else {
                        openMobileSidebar();
                    }
                } else {
                    sidebar.classList.toggle('collapsed');
                    const isCollapsed = sidebar.classList.contains('collapsed');
                    localStorage.setItem('sidebar_collapsed', isCollapsed);
                }
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', toggleSidebar);
            }

            if (closeMobileBtn) {
                closeMobileBtn.addEventListener('click', closeMobileSidebar);
            }

            if (overlay) {
                overlay.addEventListener('click', closeMobileSidebar);
            }

            // Close mobile sidebar when clicking menu links or buttons inside sidebar
            const navLinks = sidebar.querySelectorAll('a, button');
            navLinks.forEach(function (link) {
                link.addEventListener('click', function () {
                    if (isMobile()) {
                        closeMobileSidebar();
                    }
                });
            });

            // Close on Escape key press
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && isMobile() && sidebar.classList.contains('show')) {
                    closeMobileSidebar();
                }
            });

            // Reset states on window resize
            window.addEventListener('resize', function () {
                if (!isMobile()) {
                    closeMobileSidebar();
                    if (localStorage.getItem('sidebar_collapsed') === 'true') {
                        sidebar.classList.add('collapsed');
                    } else {
                        sidebar.classList.remove('collapsed');
                    }
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
