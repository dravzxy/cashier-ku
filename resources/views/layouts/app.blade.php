<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kasir-ku')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <nav class="navbar">
            <div class="navbar-container">
                <div class="navbar-brand">
                    <span class="brand-name">Kasir-ku</span>
                </div>
                <div class="navbar-menu">
                    @if(Auth::check())
                        <div class="user-menu">
                            <span class="user-name">{{ Auth::user()->name }}</span>
                            <span class="user-role">{{ ucfirst(Auth::user()->role) }}</span>
                            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-logout">Logout</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </nav>

        <div class="container-main">
            @if(Auth::check())
                <aside class="sidebar">
                    <ul class="sidebar-menu">
                        <li><a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        
                        @if(Auth::user()->isAdmin())
                            <li class="menu-section">MANAJEMEN</li>
                            <li><a href="{{ route('admin.barang.index') }}" class="menu-item {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}">Data Barang</a></li>
                            <li><a href="{{ route('admin.users.index') }}" class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Data User</a></li>
                            <li><a href="{{ route('admin.members.index') }}" class="menu-item {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">Data Member</a></li>
                            <li><a href="{{ route('admin.discounts.index') }}" class="menu-item {{ request()->routeIs('admin.discounts.*') ? 'active' : '' }}">Manajemen Diskon</a></li>
                            
                            <li class="menu-section">LAPORAN</li>
                            <li><a href="{{ route('admin.report.stock') }}" class="menu-item {{ request()->routeIs('admin.report.stock*') ? 'active' : '' }}">Laporan Stok</a></li>
                            <li><a href="{{ route('admin.report.sales') }}" class="menu-item {{ request()->routeIs('admin.report.sales*') ? 'active' : '' }}">Laporan Penjualan</a></li>
                        @else
                            <li><a href="{{ route('kasir.transaction.create') }}" class="menu-item {{ request()->routeIs('kasir.transaction.create') ? 'active' : '' }}">Buat Transaksi</a></li>
                            <li><a href="{{ route('kasir.transaction.history') }}" class="menu-item {{ request()->routeIs('kasir.transaction.*') ? 'active' : '' }}">Riwayat Transaksi</a></li>
                            <li><a href="{{ route('kasir.report.sales') }}" class="menu-item {{ request()->routeIs('kasir.report.*') ? 'active' : '' }}">Laporan Penjualan</a></li>
                        @endif
                    </ul>
                </aside>
            @endif

            <main class="content">
                @if($errors->any())
                    <div class="alert alert-error">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>