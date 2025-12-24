@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Temukan Produk UMKM Lokal Terbaik</h1>
        <p>Platform pendataan dan promosi UMKM beserta produk lokal dari berbagai daerah di Indonesia</p>
        
        <form action="{{ route('search') }}" method="GET" class="search-box">
            <input type="text" name="q" placeholder="Cari produk, kategori, atau UMKM...">
            <button type="submit" class="btn btn-primary">
                <i class="ri-search-line"></i> Cari
            </button>
        </form>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-number">{{ number_format($umkmCount) }}</div>
                <div class="stat-label">UMKM Terdaftar</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ number_format($productCount) }}</div>
                <div class="stat-label">Produk Tersedia</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ number_format($categoryCount) }}</div>
                <div class="stat-label">Kategori</div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
@if($categories->count() > 0)
<section class="section">
    <div class="container">
        <h2 class="section-title">Kategori Produk</h2>
        <p class="section-subtitle">Jelajahi berbagai kategori produk UMKM lokal</p>

        <div class="cards-grid" style="grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));">
            @foreach($categories as $category)
            <a href="{{ route('search', ['category' => $category->slug]) }}" class="category-card">
                <div class="category-icon">
                    <i class="ri-{{ $category->icon ?? 'price-tag-3-line' }}"></i>
                </div>
                <div class="category-name">{{ $category->name }}</div>
                <div class="category-count">{{ $category->products_count }} produk</div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products Section -->
@if($featuredProducts->count() > 0)
<section class="section" style="background: white;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <div>
                <h2 class="section-title">Produk Terbaru</h2>
                <p class="section-subtitle" style="margin-bottom: 0;">Produk-produk terbaru dari UMKM lokal</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline">
                Lihat Semua <i class="ri-arrow-right-line"></i>
            </a>
        </div>

        <div class="cards-grid">
            @foreach($featuredProducts as $product)
            <a href="{{ route('products.show', $product) }}" class="product-card">
                <div class="product-image">
                    @if($product->images->first())
                        <img src="{{ $product->images->first()->url }}" alt="{{ $product->name }}">
                    @else
                        <i class="ri-image-line"></i>
                    @endif
                </div>
                <div class="product-content">
                    @if($product->categories->first())
                        <span class="product-category">{{ $product->categories->first()->name }}</span>
                    @endif
                    <h3 class="product-title">{{ $product->name }}</h3>
                    <p class="product-umkm">
                        <i class="ri-store-2-line"></i> {{ $product->umkm->name }}
                    </p>
                    <div class="product-price">{{ $product->formatted_price }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="section" style="background: var(--gradient); color: white; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2rem; margin-bottom: 1rem;">Mulai Promosikan UMKM Anda</h2>
        <p style="margin-bottom: 2rem; opacity: 0.9;">Bergabung dengan ribuan UMKM lainnya dan jangkau lebih banyak pelanggan</p>
        <a href="{{ route('register') }}" class="btn" style="background: white; color: var(--primary);">
            <i class="ri-rocket-line"></i> Daftar Sekarang
        </a>
    </div>
</section>
@endsection
