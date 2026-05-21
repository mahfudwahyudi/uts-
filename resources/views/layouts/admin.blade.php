<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - UTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }
        .sidebar a {
            color: #ced4da;
        }
        .sidebar a:hover, .sidebar .active {
            color: #ffffff;
            text-decoration: none;
        }
        .sidebar .nav-link.active {
            background: rgba(255,255,255,.1);
        }
        .content {
            padding: 2rem;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <aside class="sidebar p-3">
            <div class="text-white mb-4">
                <h4>UTS Admin</h4>
                <small>Sistem Kategori / Produk / Transaksi</small>
            </div>
            <nav class="nav flex-column">
                <a class="nav-link px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fa fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a class="nav-link px-3 py-2 {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">
                    <i class="fa fa-list-alt me-2"></i> Kategori
                </a>
                <a class="nav-link px-3 py-2 {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}" href="{{ route('admin.produk.index') }}">
                    <i class="fa fa-boxes-stacked me-2"></i> Produk
                </a>
                <a class="nav-link px-3 py-2 {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}" href="{{ route('admin.transaksi.index') }}">
                    <i class="fa fa-receipt me-2"></i> Transaksi
                </a>
            </nav>
        </aside>

        <main class="flex-grow-1 content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
