@extends('owner.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary"><i class="ri-store-2-line"></i></div>
        <div class="stat-info">
            <h3>{{ $stats['umkm_count'] }}</h3>
            <p>UMKM Saya</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning"><i class="ri-shopping-bag-line"></i></div>
        <div class="stat-info">
            <h3>{{ $stats['product_count'] }}</h3>
            <p>Total Produk</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success"><i class="ri-check-double-line"></i></div>
        <div class="stat-info">
            <h3>{{ $stats['active_products'] }}</h3>
            <p>Produk Aktif</p>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">UMKM Saya</h3>
            <a href="{{ route('owner.umkm.create') }}" class="btn btn-sm btn-primary"><i class="ri-add-line"></i> Tambah</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <table class="table">
                <thead><tr><th>Nama</th><th>Produk</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($umkm as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->products->count() }}</td>
                        <td>@if($item->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align: center; color: var(--gray);">Belum ada UMKM</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Produk Terbaru</h3>
            <a href="{{ route('owner.products.create') }}" class="btn btn-sm btn-primary"><i class="ri-add-line"></i> Tambah</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <table class="table">
                <thead><tr><th>Produk</th><th>Harga</th><th>Stok</th></tr></thead>
                <tbody>
                    @forelse($recentProducts as $product)
                    <tr>
                        <td>{{ Str::limit($product->name, 25) }}</td>
                        <td>{{ $product->formatted_price }}</td>
                        <td>{{ $product->stock }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align: center; color: var(--gray);">Belum ada produk</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
