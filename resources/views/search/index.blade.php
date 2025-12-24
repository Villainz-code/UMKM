@extends('layouts.app')

@section('title', 'Pencarian Produk')

@section('content')
<section class="section" style="background: var(--gradient); color: white; padding: 3rem 0;">
    <div class="container">
        <h1 style="text-align: center; margin-bottom: 2rem;">Pencarian Produk</h1>
        <form action="{{ route('search') }}" method="GET" class="search-box" style="max-width: 800px; margin: 0 auto;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk...">
            <button type="submit" class="btn btn-primary"><i class="ri-search-line"></i> Cari</button>
        </form>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 280px 1fr; gap: 2rem;">
            <!-- Filters -->
            <aside>
                <div style="background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: var(--shadow);">
                    <form action="{{ route('search') }}" method="GET">
                        <input type="hidden" name="q" value="{{ request('q') }}">
                        
                        <div style="margin-bottom: 1.5rem;">
                            <h4 style="margin-bottom: 0.75rem;">Kategori</h4>
                            <select name="category" onchange="this.form.submit()" style="width: 100%; padding: 0.5rem; border: 1px solid var(--gray-light); border-radius: 0.5rem;">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <h4 style="margin-bottom: 0.75rem;">UMKM</h4>
                            <select name="umkm" onchange="this.form.submit()" style="width: 100%; padding: 0.5rem; border: 1px solid var(--gray-light); border-radius: 0.5rem;">
                                <option value="">Semua UMKM</option>
                                @foreach($umkmList as $umkm)
                                    <option value="{{ $umkm->slug }}" {{ request('umkm') == $umkm->slug ? 'selected' : '' }}>{{ $umkm->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <h4 style="margin-bottom: 0.75rem;">Rentang Harga</h4>
                            <div style="display: flex; gap: 0.5rem;">
                                <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}" style="width: 50%; padding: 0.5rem; border: 1px solid var(--gray-light); border-radius: 0.5rem;">
                                <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}" style="width: 50%; padding: 0.5rem; border: 1px solid var(--gray-light); border-radius: 0.5rem;">
                            </div>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <h4 style="margin-bottom: 0.75rem;">Urutkan</h4>
                            <select name="sort" onchange="this.form.submit()" style="width: 100%; padding: 0.5rem; border: 1px solid var(--gray-light); border-radius: 0.5rem;">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="ri-filter-line"></i> Terapkan</button>
                    </form>
                </div>
            </aside>

            <!-- Results -->
            <div>
                <p style="margin-bottom: 1rem; color: var(--gray);">Ditemukan {{ $products->total() }} produk</p>
                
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
                        <i class="ri-search-line" style="font-size: 4rem; display: block; margin-bottom: 1rem;"></i>
                        <p>Tidak ditemukan produk dengan kata kunci tersebut</p>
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
