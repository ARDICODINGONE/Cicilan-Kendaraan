<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>CICILAN</title>

    <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 220px;
            --sidebar-collapsed-width: 80px;
        }

        #wrapper .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        #content-wrapper {
            margin-left: var(--sidebar-width);
            transition: margin-left 220ms ease;
        }

        body.sidebar-toggled #wrapper .sidebar,
        #accordionSidebar.toggled {
            width: var(--sidebar-collapsed-width) !important;
        }

        body.sidebar-toggled #content-wrapper {
            margin-left: var(--sidebar-collapsed-width);
        }

        @media (max-width: 992px) {
            #wrapper .sidebar {
                position: relative;
                width: auto;
                height: auto;
            }

            #content-wrapper {
                margin-left: 0;
            }
        }

        #wrapper .sidebar::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }
    </style>

    @stack('head')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}">
                <div class="sidebar-brand-icon">
                    <img src="{{ asset('images/logo-car.svg') }}" alt="Logo" style="height:40px; width:auto;">
                </div>
                <div class="sidebar-brand-text mx-3">cicilan mobil</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Master</div>
            @admin
            <li class="nav-item {{ request()->routeIs('petugas.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('petugas.index') }}"><i class="fas fa-fw fa-user-tie"></i><span>Petugas</span></a>
            </li>
            @endadmin
            <li class="nav-item {{ request()->routeIs('pembeli.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('pembeli.index') }}"><i class="fas fa-fw fa-user"></i><span>Pembeli</span></a>
            </li>
            @admin
            
            <li class="nav-item {{ request()->routeIs('activity_logs.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('activity_logs.index') }}"><i class="fas fa-fw fa-clipboard-list"></i><span>Activity Logs</span></a>
            </li>
            @endadmin
            <li class="nav-item {{ request()->routeIs('mobil.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('mobil.index') }}"><i class="fas fa-fw fa-car"></i><span>Mobil</span></a>
            </li>
            <li class="nav-item {{ request()->routeIs('paket.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('paket.index') }}"><i class="fas fa-fw fa-box"></i><span>Paket</span></a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Transaksi</div>

            <li class="nav-item {{ request()->routeIs('kredit.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('kredit.index') }}"><i class="fas fa-fw fa-file-invoice-dollar"></i><span>Kredit</span></a>
            </li>
            <li class="nav-item {{ request()->routeIs('bayar_cicilan.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('bayar_cicilan.index') }}"><i class="fas fa-fw fa-receipt"></i><span>Cicilan</span></a>
            </li>
            <li class="nav-item {{ request()->routeIs('beli_cash.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('beli_cash.index') }}"><i class="fas fa-fw fa-receipt"></i><span>Cash</span></a>
            </li>

            @admin
            <li class="nav-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <a class="nav-link" href="#" data-toggle="collapse" data-target="#laporanMenu" aria-expanded="false" aria-controls="laporanMenu"><i class="fas fa-fw fa-chart-line"></i><span>Laporan</span></a>
                <div id="laporanMenu" class="collapse">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('laporan.cicilan') }}">Pembayaran Cicilan</a>
                        <a class="collapse-item" href="{{ route('laporan.kredit') }}">Kredit</a>
                        <a class="collapse-item" href="{{ route('laporan.cash') }}">Beli Cash</a>
                    </div>
                </div>
            </li>
            @endadmin

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name ?? 'Guest' }}</span>
                                <img class="img-profile rounded-circle" src="{{ asset('sb-admin-2/img/undraw_profile.svg') }}">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Logout</button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    @yield('content')
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>© {{ date('Y') }} Cicilan</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Scripts -->
    <script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>

    @stack('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form[role="search"]').forEach(function (form) {
                var input = form.querySelector('input[name="q"]');
                if (!input) return;

                var table = null;
                var next = form.nextElementSibling;
                if (next && next.querySelector) {
                    table = next.querySelector('table');
                }
                if (!table) {
                    var parent = form.parentElement;
                    table = parent.querySelector('table');
                }
                if (!table) return;

                var tbody = table.tBodies && table.tBodies[0] ? table.tBodies[0] : table;

                function showAll() {
                    Array.from(tbody.rows).forEach(function (r) { r.style.display = ''; });
                }

                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var q = (input.value || '').trim().toLowerCase();
                    if (!q) { showAll(); return; }

                    Array.from(tbody.rows).forEach(function (row) {
                        var text = row.innerText.toLowerCase();
                        row.style.display = text.indexOf(q) !== -1 ? '' : 'none';
                    });
                });

                // intercept reset link inside the form (if present)
                var resetLink = form.querySelector('a');
                if (resetLink) {
                    resetLink.addEventListener('click', function (ev) {
                        ev.preventDefault();
                        input.value = '';
                        showAll();
                    });
                }
            });
        });
    </script>
</body>

</html>
