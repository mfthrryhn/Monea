
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'MONEA') | Smart Money, Better Future</title>

    <!-- Google Font -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,600,700">

    <!-- CSS dan JavaScript Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        :root {
            --monea-primary: #2563eb;
            --monea-dark: #142d4e;
            --monea-background: #f4f7fb;
            --monea-text: #263445;
            --monea-muted: #94a3b8;
        }

        body {
            font-family: 'Source Sans Pro', sans-serif;
            color: var(--monea-text);
            background: var(--monea-background);
        }

        /* ==============================
           NAVBAR
        ============================== */

        .main-header {
            border-bottom: 1px solid #e8edf4;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
            height: 57px;
        }

        .main-header .nav-link {
            color: #475569;
            font-size: 14px;
        }

        .main-header .nav-link:hover {
            color: var(--monea-primary);
        }

        .navbar-brand-title {
            color: var(--monea-dark);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: .4px;
        }

        .navbar-user {
            font-weight: 600;
        }

        .navbar-user-icon {
            color: var(--monea-primary);
            font-size: 17px;
            vertical-align: middle;
        }

        .dropdown-menu {
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .08);
            padding: 7px;
        }

        .dropdown-item {
            border-radius: 6px;
            font-size: 13px;
            padding: 9px 12px;
        }

        /* ==============================
           SIDEBAR
        ============================== */

        .main-sidebar {
            background: var(--monea-dark) !important;
            box-shadow: 3px 0 15px rgba(15, 23, 42, .08);
        }

        .brand-link {
            height: 57px;
            border-bottom: 1px solid rgba(255, 255, 255, .09) !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-link i {
            font-size: 19px;
            color: #60a5fa !important;
        }

        .brand-link .brand-text {
            font-size: 20px;
            font-weight: 700 !important;
            letter-spacing: 1px;
        }

        .user-panel {
            border-bottom: 1px solid rgba(255, 255, 255, .10) !important;
            padding: 13px 5px 17px !important;
            align-items: center;
        }

        .user-panel .image {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: rgba(255, 255, 255, .10);
            border-radius: 50%;
        }

        .user-panel .image i {
            font-size: 23px;
            color: #bfdbfe !important;
        }

        .user-panel .info {
            padding-left: 10px;
        }

        .user-panel .info a {
            color: #fff !important;
            font-size: 13px;
            font-weight: 600;
            max-width: 165px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-heading {
            color: #8fa8c6;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 17px 15px 7px;
        }

        .nav-sidebar .nav-item {
            margin-bottom: 3px;
        }

        .nav-sidebar .nav-link {
            color: #d2deed !important;
            border-radius: 7px;
            margin: 0 8px;
            padding: 10px 12px;
            font-size: 13px;
            transition: .2s;
        }

        .nav-sidebar .nav-link .nav-icon {
            font-size: 15px !important;
            margin-right: 7px;
            width: 20px;
            color: #9bb4d1;
        }

        .nav-sidebar .nav-link:hover {
            color: #fff !important;
            background: rgba(255, 255, 255, .08);
        }

        .nav-sidebar .nav-link.active {
            color: #fff !important;
            background: var(--monea-primary) !important;
            box-shadow: 0 4px 10px rgba(37, 99, 235, .22);
        }

        .nav-sidebar .nav-link.active .nav-icon {
            color: #fff !important;
        }

        .nav-treeview {
            padding-top: 4px;
            padding-bottom: 4px;
        }

        .nav-treeview .nav-link {
            padding: 8px 10px 8px 39px !important;
            margin-left: 8px;
            margin-right: 8px;
            font-size: 12px;
        }

        .nav-treeview .nav-icon {
            font-size: 8px !important;
            width: 13px !important;
            margin-right: 7px !important;
        }

        .nav-treeview .nav-link.active {
            background: rgba(37, 99, 235, .24) !important;
            box-shadow: none;
            color: #fff !important;
        }

        .nav-sidebar .right {
            top: 13px;
        }

        /* ==============================
           CONTENT
        ============================== */

        .content-wrapper {
            background: var(--monea-background);
            min-height: calc(100vh - 57px);
        }

        .content-header {
            padding: 22px 20px 12px;
        }

        .content-header h1 {
            color: var(--monea-text);
            font-size: 22px;
            font-weight: 700;
            margin: 0;
        }

        .content {
            padding: 8px 0 25px;
        }

        .content > .container-fluid {
            padding-left: 20px;
            padding-right: 20px;
        }

        /* ==============================
           FOOTER
        ============================== */

        .main-footer {
            background: #fff;
            border-top: 1px solid #e8edf4;
            color: #64748b;
            font-size: 12px;
            padding: 13px 15px;
        }

        .main-footer strong {
            color: var(--monea-primary);
            font-weight: 700;
        }

        .main-footer small {
            color: #94a3b8;
            font-size: 10px;
        }

        /* ==============================
           RESPONSIVE
        ============================== */

        @media (max-width: 767px) {
            .content-header {
                padding: 18px 12px 10px;
            }

            .content-header h1 {
                font-size: 19px;
            }

            .content > .container-fluid {
                padding-left: 12px;
                padding-right: 12px;
            }

            .navbar-brand-title {
                font-size: 14px;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- ==============================
         NAVBAR
    ============================== -->

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link"
                   data-widget="pushmenu"
                   href="#"
                   role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link navbar-brand-title">
                    MONEA
                </span>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">

            <!-- Informasi Pengguna -->
            <li class="nav-item dropdown">
                <a class="nav-link navbar-user"
                   data-toggle="dropdown"
                   href="#">

                    <i class="far fa-user-circle navbar-user-icon mr-1"></i>

                    {{ auth()->user()->name }}

                    <i class="fas fa-chevron-down ml-1"
                       style="font-size: 9px;"></i>
                </a>

                <div class="dropdown-menu dropdown-menu-right">

                    <div class="px-3 py-2">
                        <div class="font-weight-bold"
                             style="font-size: 13px; color: #263445;">
                            {{ auth()->user()->name }}
                        </div>

                        <small class="text-muted">
                            {{ auth()->user()->email }}
                        </small>
                    </div>

                    <div class="dropdown-divider"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="dropdown-item text-danger">

                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Keluar dari Akun
                        </button>
                    </form>

                </div>
            </li>

        </ul>

    </nav>

    <!-- ==============================
         SIDEBAR
    ============================== -->

    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <!-- Logo -->
        <a href="{{ route('dashboard') }}" class="brand-link">

            <i class="fas fa-wallet mr-2"></i>

            <span class="brand-text text-white">
                MONEA
            </span>

        </a>

        <div class="sidebar">

            <!-- Informasi Pengguna -->
            <div class="user-panel mt-3 mb-2 d-flex">

                <div class="image">
                    <i class="fas fa-user-circle"></i>
                </div>

                <div class="info">
                    <a href="#" class="d-block">
                        {{ auth()->user()->name }}
                    </a>
                </div>

            </div>

            <!-- Navigasi -->
            <nav class="mt-2">

                <ul class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu"
                    data-accordion="false">

                    <!-- MENU UTAMA -->
                    <li class="sidebar-heading">
                        Menu Utama
                    </li>

                    <!-- Dashboard -->
                    <li class="nav-item">

                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-th-large"></i>

                            <p>Dashboard</p>

                        </a>

                    </li>

                    <!-- Dompet Saya -->
                    <li class="nav-item">

                        <a href="{{ route('wallets.index') }}"
                           class="nav-link {{ request()->routeIs('wallets.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-wallet"></i>

                            <p>Dompet Saya</p>

                        </a>

                    </li>

                    <!-- Alokasi Bulanan -->
                    <li class="nav-item">

                        <a href="{{ route('allocations.index') }}"
                           class="nav-link {{ request()->routeIs('allocations.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-piggy-bank"></i>

                            <p>Alokasi Bulanan</p>

                        </a>

                    </li>

                    <!-- Transaksi -->
                    <li class="nav-item">

                        <a href="{{ route('transactions.index') }}"
                           class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-exchange-alt"></i>

                            <p>Transaksi</p>

                        </a>

                    </li>

                    <!-- Tabungan -->
                    <li class="nav-item">

                        <a href="{{ route('savings.index') }}"
                           class="nav-link {{ request()->routeIs('savings.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-coins"></i>

                            <p>Target Tabungan</p>

                        </a>

                    </li>

                    <!-- LAPORAN -->
                    <li class="sidebar-heading">
                        Laporan Keuangan
                    </li>

                    <li class="nav-item has-treeview
                        {{ request()->routeIs('reports.*') ? 'menu-open' : '' }}">

                        <a href="#"
                           class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-chart-pie"></i>

                            <p>
                                Laporan
                                <i class="right fas fa-angle-left"></i>
                            </p>

                        </a>

                        <ul class="nav nav-treeview">

                            <!-- Laporan Pemasukan dan Pengeluaran -->
                            <li class="nav-item">

                                <a href="{{ route('reports.index') }}"
                                   class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}">

                                    <i class="far fa-circle nav-icon"></i>

                                    <p>Pemasukan & Pengeluaran</p>

                                </a>

                            </li>

                            <!-- Laporan Alokasi -->
                            <li class="nav-item">

                                <a href="{{ route('reports.allocations') }}"
                                   class="nav-link {{ request()->routeIs('reports.allocations') ? 'active' : '' }}">

                                    <i class="far fa-circle nav-icon"></i>

                                    <p>Alokasi Bulanan</p>

                                </a>

                            </li>

                        </ul>

                    </li>

                    <!-- PENGELOLAAN -->
                    <li class="sidebar-heading">
                        Pengelolaan
                    </li>

                    <!-- Kategori Dompet -->
                    <li class="nav-item">

                        <a href="{{ route('categories.index') }}"
                           class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-tags"></i>

                            <p>Kategori Dompet</p>

                        </a>

                    </li>

                    <!-- Pengaturan -->
                    <li class="nav-item">

                        <a href="{{ route('settings.index') }}"
                           class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">

                            <i class="nav-icon fas fa-cog"></i>

                            <p>Pengaturan</p>

                        </a>

                    </li>

                </ul>

            </nav>

        </div>

    </aside>

    <!-- ==============================
         MAIN CONTENT
    ============================== -->

    <div class="content-wrapper">

        <!-- Judul Halaman -->
        <section class="content-header">

            <div class="container-fluid">

                <h1>
                    @yield('page-title', 'Dashboard')
                </h1>

            </div>

        </section>

        <!-- Isi Halaman -->
        <section class="content">

            <div class="container-fluid">

                @yield('content')

            </div>

        </section>

    </div>

    <!-- ==============================
         FOOTER
    ============================== -->

    <footer class="main-footer text-center">

        <strong>MONEA</strong> - Smart Money, Better Future.

        <br>

        <small>
            &copy; {{ date('Y') }} MONEA. All rights reserved.
        </small>

    </footer>

</div>

@stack('scripts')

</body>
</html>
