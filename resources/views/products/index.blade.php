@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<section class="section">
    <div class="container">
        <h1 class="section-title">Semua Produk</h1>
        <p class="section-subtitle">Jelajahi berbagai produk UMKM lokal</p>

        <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem;">
            <!-- Sidebar Filters -->
            <aside>
                <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: var(--shadow);">
                    <h3 style="margin-bottom: 1rem; font-size: 1rem;">Kategori</h3>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;">
                            <a href="{{ route('products.index') }}" style="color: {{ !request('category') ? 'var(--primary)' : 'var(--gray)' }};">Semua Kategori</a>
                        </li>
                        @foreach($categories as $category)
                        <li style="margin-bottom: 0.5rem;">
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" style="color: {{ request('category') == $category->slug ? 'var(--primary)' : 'var(--gray)' }};">
                                {{ $category->name }} ({{ $category->products_count }})
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            <!-- Products Grid -->
            <div>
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
                            <p class="product-umkm"><i class="ri-store-2-line"></i> {{ $product->umkm->name }}</p>
                            <div class="product-price">{{ $product->formatted_price }}</div>
                        </div>
                    </a>
                    @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 3rem; color: var(--gray);">
                        <i class="ri-shopping-bag-line" style="font-size: 4rem; display: block; margin-bottom: 1rem;"></i>
                        <p>Belum ada produk</p>
                    </div>
                    @endforelse
                </div>

                <div class="pagination">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
