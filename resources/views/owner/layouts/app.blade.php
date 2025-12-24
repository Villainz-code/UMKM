<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - UMKM Owner</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0ea5e9;
            --primary-dark: #0284c7;
            --primary-light: #38bdf8;
            --secondary: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #1e293b;
            --light: #ffffff;
            --gray: #64748b;
            --gray-light: #e2e8f0;
            --gradient: linear-gradient(135deg, #0ea5e9 0%, #22d3ee 100%);
            --shadow: 0 4px 6px -1px rgb(14 165 233 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(14 165 233 / 0.1);
            --sidebar-width: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background-color: #f1f5f9; color: var(--dark); line-height: 1.6; }
        a { text-decoration: none; color: inherit; }

        .sidebar { position: fixed; left: 0; top: 0; bottom: 0; width: var(--sidebar-width); background: var(--dark); color: white; z-index: 1000; overflow-y: auto; }
        .sidebar-header { padding: 1.5rem; display: flex; align-items: center; gap: 0.75rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-brand { font-size: 1.25rem; font-weight: 700; color: var(--primary-light); }
        .sidebar-menu { padding: 1rem 0; }
        .menu-label { padding: 0.75rem 1.5rem; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--gray); font-weight: 600; }
        .menu-item { display: flex; align-items: center; gap: 0.75rem; padding: 0.875rem 1.5rem; color: rgba(255,255,255,0.7); transition: all 0.3s; border-left: 3px solid transparent; }
        .menu-item:hover { background: rgba(255,255,255,0.05); color: white; }
        .menu-item.active { background: rgba(16, 185, 129, 0.2); border-left-color: var(--primary); color: white; }
        .menu-item i { font-size: 1.25rem; }

        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar { background: white; padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; box-shadow: var(--shadow); position: sticky; top: 0; z-index: 100; }
        .topbar-title { font-size: 1.25rem; font-weight: 600; }
        .user-dropdown { display: flex; align-items: center; gap: 0.75rem; padding: 0.5rem 1rem; background: var(--light); border-radius: 0.5rem; }
        .user-avatar { width: 36px; height: 36px; background: var(--gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; }

        .content { padding: 1.5rem; }
        .card { background: white; border-radius: 1rem; box-shadow: var(--shadow); overflow: hidden; }
        .card-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--gray-light); display: flex; justify-content: space-between; align-items: center; }
        .card-title { font-size: 1.125rem; font-weight: 600; }
        .card-body { padding: 1.5rem; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem; }
        .stat-card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: var(--shadow); display: flex; align-items: center; gap: 1rem; }
        .stat-icon { width: 56px; height: 56px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .stat-icon.primary { background: rgba(16, 185, 129, 0.1); color: var(--primary); }
        .stat-icon.warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .stat-icon.success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .stat-info h3 { font-size: 1.75rem; font-weight: 700; }
        .stat-info p { color: var(--gray); font-size: 0.875rem; }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.625rem 1.25rem; border-radius: 0.5rem; font-weight: 500; font-size: 0.875rem; transition: all 0.3s; border: none; cursor: pointer; }
        .btn-sm { padding: 0.5rem 0.875rem; font-size: 0.8125rem; }
        .btn-primary { background: var(--gradient); color: white; }
        .btn-secondary { background: var(--gray-light); color: var(--dark); }
        .btn-danger { background: var(--danger); color: white; }
        .btn-warning { background: var(--warning); color: white; }

        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--gray-light); }
        .table th { font-weight: 600; color: var(--gray); font-size: 0.875rem; text-transform: uppercase; background: var(--light); }

        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; font-weight: 500; margin-bottom: 0.5rem; }
        .form-control { width: 100%; padding: 0.75rem 1rem; border: 2px solid var(--gray-light); border-radius: 0.5rem; font-size: 0.95rem; transition: all 0.3s; }
        .form-control:focus { outline: none; border-color: var(--primary); }
        textarea.form-control { min-height: 120px; resize: vertical; }
        .form-check { display: flex; align-items: center; gap: 0.5rem; }

        .alert { padding: 1rem 1.5rem; border-radius: 0.5rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.75rem; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .alert-warning { background: #fef3c7; color: #92400e; }

        .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 600; }
        .badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .badge-primary { background: rgba(16, 185, 129, 0.1); color: var(--primary); }

        .image-preview { display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 1rem; }
        .preview-item { position: relative; width: 100px; height: 100px; border-radius: 0.5rem; overflow: hidden; box-shadow: var(--shadow); }
        .preview-item img { width: 100%; height: 100%; object-fit: cover; }
        .preview-delete { position: absolute; top: 0.25rem; right: 0.25rem; width: 24px; height: 24px; background: var(--danger); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 0.875rem; }

        .filters { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
        .pagination { display: flex; gap: 0.5rem; margin-top: 1.5rem; justify-content: center; }
        .pagination a, .pagination span { padding: 0.5rem 1rem; border-radius: 0.5rem; background: white; box-shadow: var(--shadow); }
        .pagination .current { background: var(--primary); color: white; }

        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="ri-store-2-line" style="color: var(--primary-light); font-size: 1.5rem;"></i>
            <span class="sidebar-brand">UMKM Panel</span>
        </div>
        <nav class="sidebar-menu">
            <div class="menu-label">Menu</div>
            <a href="{{ route('owner.dashboard') }}" class="menu-item {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                <i class="ri-dashboard-line"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('owner.umkm.index') }}" class="menu-item {{ request()->routeIs('owner.umkm.*') ? 'active' : '' }}">
                <i class="ri-store-2-line"></i><span>UMKM Saya</span>
            </a>
            <a href="{{ route('owner.products.index') }}" class="menu-item {{ request()->routeIs('owner.products.*') ? 'active' : '' }}">
                <i class="ri-shopping-bag-line"></i><span>Produk Saya</span>
            </a>
            <div class="menu-label">Lainnya</div>
            <a href="{{ route('home') }}" class="menu-item"><i class="ri-external-link-line"></i><span>Lihat Website</span></a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-item" style="width: 100%; background: none; border: none; cursor: pointer; text-align: left;">
                    <i class="ri-logout-box-line"></i><span>Logout</span>
                </button>
            </form>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>
            <div class="user-dropdown">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div style="font-weight: 500;">{{ auth()->user()->name }}</div>
                    <div style="font-size: 0.75rem; color: var(--gray);">UMKM Owner</div>
                </div>
            </div>
        </header>
        <div class="content">
            @if(session('success'))<div class="alert alert-success"><i class="ri-check-line"></i>{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-error"><i class="ri-error-warning-line"></i>{{ session('error') }}</div>@endif
            @if(session('warning'))<div class="alert alert-warning"><i class="ri-alert-line"></i>{{ session('warning') }}</div>@endif
            @yield('content')
        </div>
    </main>
    @stack('scripts')
</body>
</html>
