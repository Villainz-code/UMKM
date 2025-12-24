<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light">
    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', 'UMKM Lokal') - Produk UMKM Indonesia</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --primary: #0ea5e9; /* Sky 500 */
            --primary-dark: #0284c7; /* Sky 600 */
            --primary-light: #e0f2fe; /* Sky 100 - Very light for backgrounds */
            --primary-text: #0c4a6e; /* Sky 900 - Dark text variation */
            --secondary: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #0f172a; /* Slate 900 - Softer than pure black */
            --light: #ffffff;
            --gray: #64748b; /* Slate 500 */
            --gray-light: #f1f5f9; /* Slate 100 */
            --gray-border: #e2e8f0; /* Slate 200 */
            --gradient: linear-gradient(135deg, #0ea5e9 0%, #38bdf8 100%);
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --radius-sm: 0.375rem;
            --radius: 0.75rem;
            --radius-lg: 1rem;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #ffffff !important;
            color: var(--dark);
            line-height: 1.7; /* Increased for readability */
            font-size: 1rem;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--gray-border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px; /* Taller navbar */
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary-text);
            letter-spacing: -0.025em;
        }

        .navbar-brand i {
            font-size: 1.5rem;
            color: var(--primary);
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 2.5rem;
        }

        .navbar-link {
            font-weight: 500;
            color: var(--gray);
            transition: all 0.2s;
            font-size: 0.9375rem;
        }

        .navbar-link:hover {
            color: var(--primary);
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem; /* Larger touch target */
            border-radius: var(--radius);
            font-weight: 600;
            font-size: 0.9375rem;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            line-height: 1;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 1px 2px 0 rgba(14, 165, 233, 0.3);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.4);
        }

        .btn-secondary {
            background: white;
            color: var(--dark);
            border-color: var(--gray-border);
            box-shadow: var(--shadow-sm);
        }

        .btn-secondary:hover {
            background: var(--gray-light);
            border-color: #cbd5e1;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary-light);
            color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        /* Hero Section */
        .hero {
            background: white;
            padding: 5rem 1.5rem;
            text-align: center;
            color: var(--dark);
            position: relative;
            overflow: hidden;
        }

        /* Hero gradient removed to force white */

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            color: var(--primary);
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.25rem;
            color: var(--gray);
            margin-bottom: 2.5rem;
        }

        .search-box {
            background: white;
            border: 1px solid var(--gray-border);
            border-radius: 100px; /* Pill shape */
            padding: 0.375rem;
            display: flex;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: var(--shadow);
            transition: all 0.2s ease;
        }

        .search-box:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
            transform: translateY(-1px);
        }

        .search-box input {
            flex: 1; /* Fix: Input should fill space */
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            border: none;
            outline: none;
            background: transparent;
        }

        .search-box button {
            border-radius: 100px;
            padding: 0.5rem 1.5rem;
        }

        /* Container */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Section */
        .section {
            padding: 6rem 0; /* More whitespace */
        }

        .section-title {
            font-size: 2.25rem;
            font-weight: 800; /* Bolder headings */
            margin-bottom: 0.75rem;
            letter-spacing: -0.025em; /* Tighter letter spacing for headings */
            color: var(--dark);
        }

        .section-subtitle {
            color: var(--gray);
            margin-bottom: 3rem;
            font-size: 1.125rem;
            max-width: 600px;
        }

        /* Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 3rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 1rem;
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .stat-label {
            opacity: 0.8;
        }

        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        /* Product Card */
        .product-card {
            background: white;
            border: 1px solid var(--gray-border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-light);
        }

        .product-image {
            height: 200px;
            background: var(--gray-light);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-image i {
            font-size: 3rem;
            color: var(--gray);
        }

        .product-content {
            padding: 1.25rem;
        }

        .product-category {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: var(--primary-light);
            color: white;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .product-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-umkm {
            font-size: 0.875rem;
            color: var(--gray);
            margin-bottom: 0.75rem;
        }

        .product-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
        }

        /* Category Card */
        .category-card {
            background: white;
            padding: 2rem;
            border-radius: var(--radius-lg);
            text-align: center;
            border: 1px solid var(--gray-border);
            transition: all 0.2s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .category-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
            border-color: var(--primary);
        }

        .category-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .category-icon i {
            font-size: 1.5rem;
            color: white;
        }

        .category-name {
            font-weight: 600;
        }

        .category-count {
            font-size: 0.875rem;
            color: var(--gray);
        }

        /* UMKM Card */
        .umkm-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s;
        }

        .umkm-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .umkm-header {
            background: var(--gradient);
            padding: 2rem;
            text-align: center;
            color: white;
        }

        .umkm-logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            overflow: hidden;
        }

        .umkm-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .umkm-logo i {
            font-size: 2rem;
            color: var(--primary);
        }

        .umkm-content {
            padding: 1.25rem;
        }

        .umkm-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .umkm-address {
            font-size: 0.875rem;
            color: var(--gray);
        }

        /* Footer */
        .footer {
            background: white; /* Clean white footer */
            border-top: 1px solid var(--gray-border);
            color: var(--dark);
            padding: 5rem 0 2rem;
            margin-top: 6rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr; /* Brand takes more space */
            gap: 4rem;
            margin-bottom: 4rem;
        }

        .footer-brand {
            font-size: 1.25rem;
            font-weight: 800;
            margin-bottom: 1rem;
            color: var(--primary-text);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-title {
            font-weight: 700;
            margin-bottom: 1.25rem;
            color: var(--dark);
            font-size: 0.9375rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .footer-links a {
            color: var(--gray);
            transition: color 0.2s;
            display: block;
            margin-bottom: 0.75rem;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-border);
            color: var(--gray);
            font-size: 0.875rem;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }

        .pagination a, .pagination span {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            background: white;
            box-shadow: var(--shadow);
            transition: all 0.3s;
        }

        .pagination a:hover {
            background: var(--primary);
            color: white;
        }

        .pagination .current {
            background: var(--primary);
            color: white;
        }

        /* Alert */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
        }

        /* Mobile Responsive */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark);
        }

        @media (max-width: 768px) {
            .navbar-menu {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .search-box {
                flex-direction: column;
            }

            .search-box button {
                width: 100%;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('home') }}" class="navbar-brand">
                <i class="ri-store-2-line"></i>
                UMKM Lokal
            </a>

            <div class="navbar-menu">
                <a href="{{ route('home') }}" class="navbar-link">Beranda</a>
                <a href="{{ route('products.index') }}" class="navbar-link">Produk</a>
                <a href="{{ route('umkm.index') }}" class="navbar-link">UMKM</a>
                <a href="{{ route('search') }}" class="navbar-link">Cari</a>
            </div>

            <div class="navbar-actions">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                            <i class="ri-dashboard-line"></i> Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('owner.dashboard') }}" class="btn btn-primary">
                            <i class="ri-dashboard-line"></i> Dashboard
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @endauth
            </div>

            <button class="mobile-menu-btn">
                <i class="ri-menu-line"></i>
            </button>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div>
                    <div class="footer-brand">UMKM Lokal</div>
                    <p style="color: var(--gray-light);">Platform pendataan dan promosi UMKM beserta produk lokal Indonesia.</p>
                </div>
                <div>
                    <h4 class="footer-title">Navigasi</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}">Produk</a></li>
                        <li><a href="{{ route('umkm.index') }}">UMKM</a></li>
                        <li><a href="{{ route('search') }}">Pencarian</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-title">Akun</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Daftar</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-title">Kontak</h4>
                    <ul class="footer-links">
                        <li><i class="ri-mail-line"></i> info@umkmlokal.id</li>
                        <li><i class="ri-phone-line"></i> (021) 123-4567</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} UMKM Lokal. All rights reserved.
            </div>
        </div>
    </footer>

    @stack('scripts')
    <script>
        // Nuclear option to force white background
        document.addEventListener('DOMContentLoaded', function() {
            document.body.style.backgroundColor = '#ffffff';
            document.body.style.color = '#1e293b';
            
            // Force hero to be white
            const hero = document.querySelector('.hero');
            if(hero) {
                hero.style.backgroundColor = '#ffffff';
                hero.style.backgroundImage = 'none';
            }
        });
    </script>
</body>
</html>
