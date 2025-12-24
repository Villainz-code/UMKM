@extends('layouts.app')

@section('title', $product->name)

@section('content')
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
            <!-- Product Images -->
            <div>
                <div style="border-radius: 1rem; overflow: hidden; margin-bottom: 1rem; box-shadow: var(--shadow);">
                    @if($product->images->count() > 0)
                        <img id="mainImage" src="{{ $product->images->first()->url }}" alt="{{ $product->name }}" style="width: 100%; height: 400px; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 400px; background: var(--gray-light); display: flex; align-items: center; justify-content: center;">
                            <i class="ri-image-line" style="font-size: 4rem; color: var(--gray);"></i>
                        </div>
                    @endif
                </div>
                @if($product->images->count() > 1)
                <div style="display: flex; gap: 0.5rem; overflow-x: auto;">
                    @foreach($product->images as $image)
                    <img src="{{ $image->url }}" onclick="document.getElementById('mainImage').src='{{ $image->url }}'" style="width: 80px; height: 80px; object-fit: cover; border-radius: 0.5rem; cursor: pointer; border: 2px solid transparent;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='transparent'">
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div>
                <div style="margin-bottom: 1rem;">
                    @foreach($product->categories as $cat)
                        <a href="{{ route('search', ['category' => $cat->slug]) }}" class="product-category">{{ $cat->name }}</a>
                    @endforeach
                </div>

                <h1 style="font-size: 2rem; margin-bottom: 1rem;">{{ $product->name }}</h1>
                
                <div style="font-size: 2rem; font-weight: 700; color: var(--primary); margin-bottom: 1.5rem;">
                    {{ $product->formatted_price }}
                </div>

                <div style="background: var(--light); padding: 1.5rem; border-radius: 1rem; margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div style="width: 50px; height: 50px; background: var(--gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="ri-store-2-line" style="font-size: 1.5rem;"></i>
                        </div>
                        <div>
                            <h4 style="font-weight: 600;">{{ $product->umkm->name }}</h4>
                            <p style="color: var(--gray); font-size: 0.875rem;">{{ Str::limit($product->umkm->address, 50) }}</p>
                        </div>
                    </div>
                    <a href="{{ route('umkm.show', $product->umkm) }}" class="btn btn-outline" style="width: 100%;">
                        <i class="ri-store-2-line"></i> Lihat UMKM
                    </a>
                </div>

                <div>
                    <h3 style="margin-bottom: 0.5rem;">Deskripsi</h3>
                    <p style="color: var(--gray); line-height: 1.8;">{{ $product->description ?? 'Tidak ada deskripsi' }}</p>
                </div>

                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--gray-light);">
                    <p style="color: var(--gray); font-size: 0.875rem;"><i class="ri-stack-line"></i> Stok: {{ $product->stock }} unit</p>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div style="margin-top: 4rem;">
            <h2 class="section-title">Produk Terkait</h2>
            <div class="cards-grid">
                @foreach($relatedProducts as $related)
                <a href="{{ route('products.show', $related) }}" class="product-card">
                    <div class="product-image">
                        @if($related->images->first())
                            <img src="{{ $related->images->first()->url }}" alt="{{ $related->name }}">
                        @else
                            <i class="ri-image-line"></i>
                        @endif
                    </div>
                    <div class="product-content">
                        <h3 class="product-title">{{ $related->name }}</h3>
                        <p class="product-umkm"><i class="ri-store-2-line"></i> {{ $related->umkm->name }}</p>
                        <div class="product-price">{{ $related->formatted_price }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
