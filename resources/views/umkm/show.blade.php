@extends('layouts.app')

@section('title', $umkm->name)

@section('content')
<!-- UMKM Header -->
<section style="background: var(--gradient); padding: 3rem 0; color: white;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 2rem;">
            <div style="width: 120px; height: 120px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                @if($umkm->logo)
                    <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <i class="ri-store-2-line" style="font-size: 3rem; color: var(--primary);"></i>
                @endif
            </div>
            <div>
                <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">{{ $umkm->name }}</h1>
                <p style="opacity: 0.9; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="ri-map-pin-line"></i> {{ $umkm->address }}
                </p>
                @if($umkm->phone)
                <p style="opacity: 0.9; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="ri-phone-line"></i> {{ $umkm->phone }}
                </p>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Description -->
@if($umkm->description)
<section class="section" style="background: white;">
    <div class="container">
        <h2 class="section-title">Tentang Kami</h2>
        <p style="color: var(--gray); line-height: 1.8;">{{ $umkm->description }}</p>
    </div>
</section>
@endif

<!-- Products -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Produk Kami ({{ $products->total() }})</h2>
        
        <div class="cards-grid">
            @forelse($products as $product)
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
                    <div class="product-price">{{ $product->formatted_price }}</div>
                </div>
            </a>
            @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem; color: var(--gray);">
                <i class="ri-shopping-bag-line" style="font-size: 4rem; display: block; margin-bottom: 1rem;"></i>
                <p>UMKM ini belum memiliki produk</p>
            </div>
            @endforelse
        </div>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    </div>
</section>
@endsection
