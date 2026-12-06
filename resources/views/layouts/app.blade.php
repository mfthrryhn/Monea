
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'MONEA') | Smart Money, Better Future</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

    <!-- CSS dan JavaScript melalui Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars"></i>
                </a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link font-weight-bold">MONEA</span>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-user-circle mr-1"></i>
                    {{ auth()->user()->name }}
                </a>

                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-item-text">
                        {{ auth()->user()->email }}
                    </span>

                    <div class="dropdown-divider"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>
    <!-- End Navbar -->

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="{{ route('dashboard') }}" class="brand-link text-center">
            <i class="fas fa-wallet text-white ml-2"></i>
            <span class="brand-text text-white ml-2">MONEA</span>
        </a>

        <div class="sidebar">

            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>

                <div class="info">
                    <a href="#" class="d-block text-white">
                        {{ auth()->user()->name }}
                    </a>
                </div>
            </div>

            <!-- Menu Sidebar -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview" role="menu">

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('wallets.index') }}"
                           class="nav-link {{ request()->routeIs('wallets.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-wallet"></i>
                            <p>Dompet Saya</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('allocations.index') }}"
                           class="nav-link {{ request()->routeIs('allocations.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-piggy-bank"></i>
                            <p>Alokasi Bulanan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('transactions.index') }}"
                           class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-exchange-alt"></i>
                            <p>Transaksi</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('savings.index') }}"
                           class="nav-link {{ request()->routeIs('savings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-piggy-bank"></i>
                            <p>Tabungan</p>
                        </a>
                    </li>

                    <!-- Menu Laporan -->
                    <li class="nav-item has-treeview {{ request()->routeIs('reports.*') ? 'menu-open' : '' }}">

                        <a href="#" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>
                                Laporan
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="{{ route('reports.index') }}"
                                   class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Ringkasan Keuangan</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('reports.expenses') }}"
                                   class="nav-link {{ request()->routeIs('reports.expenses') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Analisis Pengeluaran</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('reports.transactions') }}"
                                   class="nav-link {{ request()->routeIs('reports.transactions') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Riwayat Transaksi</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('reports.detail') }}"
                                   class="nav-link {{ request()->routeIs('reports.detail') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Laporan Detail</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('settings.index') }}"
                           class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>Pengaturan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('categories.index') }}"
                           class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Kategori Dompet</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>
    <!-- End Sidebar -->

    <!-- Main Content -->
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>

    </div>
    <!-- End Main Content -->

    <!-- Footer -->
    <footer class="main-footer text-center">
        <strong>MONEA</strong> - Smart Money, Better Future.
        <br>
        <small>&copy; {{ date('Y') }} MONEA. All rights reserved.</small>
    </footer>

</div>

@stack('scripts')

</body>
</html>
