@extends('layouts.app')

@section('title', 'Daftar UMKM')

@section('content')
<section class="section">
    <div class="container">
        <h1 class="section-title">Daftar UMKM</h1>
        <p class="section-subtitle">Temukan UMKM lokal dengan berbagai produk unggulan</p>

        <div class="cards-grid">
            @forelse($umkm as $item)
            <a href="{{ route('umkm.show', $item) }}" class="umkm-card">
                <div class="umkm-header">
                    <div class="umkm-logo">
                        @if($item->logo)
                            <img src="{{ $item->logo_url }}" alt="{{ $item->name }}">
                        @else
                            <i class="ri-store-2-line"></i>
                        @endif
                    </div>
                    <h3 class="umkm-name">{{ $item->name }}</h3>
                </div>
                <div class="umkm-content">
                    <p class="umkm-address"><i class="ri-map-pin-line"></i> {{ Str::limit($item->address, 50) }}</p>
                    <p style="margin-top: 0.5rem; color: var(--primary); font-weight: 500;">{{ $item->products_count }} Produk</p>
                </div>
            </a>
            @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem; color: var(--gray);">
                <i class="ri-store-2-line" style="font-size: 4rem; display: block; margin-bottom: 1rem;"></i>
                <p>Belum ada UMKM terdaftar</p>
            </div>
            @endforelse
        </div>

        <div class="pagination">
            {{ $umkm->links() }}
        </div>
    </div>
</section>
@endsection
