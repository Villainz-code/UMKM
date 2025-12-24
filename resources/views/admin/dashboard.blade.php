@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="ri-store-2-line"></i>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($stats['umkm_count']) }}</h3>
            <p>Total UMKM</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success">
            <i class="ri-shopping-bag-line"></i>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($stats['product_count']) }}</h3>
            <p>Total Produk</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="ri-price-tag-3-line"></i>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($stats['category_count']) }}</h3>
            <p>Kategori</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="ri-user-line"></i>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($stats['user_count']) }}</h3>
            <p>Total Users</p>
        </div>
    </div>
</div>

<!-- Charts and Tables -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
    <!-- Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Statistik 6 Bulan Terakhir</h3>
        </div>
        <div class="card-body">
            <canvas id="statsChart" height="200"></canvas>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Status Aktif</h3>
        </div>
        <div class="card-body">
            <div style="display: grid; gap: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--light); border-radius: 0.5rem;">
                    <span>UMKM Aktif</span>
                    <span class="badge badge-success">{{ $stats['active_umkm'] }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--light); border-radius: 0.5rem;">
                    <span>Produk Aktif</span>
                    <span class="badge badge-success">{{ $stats['active_products'] }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--light); border-radius: 0.5rem;">
                    <span>UMKM Nonaktif</span>
                    <span class="badge badge-danger">{{ $stats['umkm_count'] - $stats['active_umkm'] }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--light); border-radius: 0.5rem;">
                    <span>Produk Nonaktif</span>
                    <span class="badge badge-danger">{{ $stats['product_count'] - $stats['active_products'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Data -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1.5rem;">
    <!-- Recent UMKM -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">UMKM Terbaru</h3>
            <a href="{{ route('admin.umkm.index') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Pemilik</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUmkm as $umkm)
                    <tr>
                        <td>{{ $umkm->name }}</td>
                        <td>{{ $umkm->user->name }}</td>
                        <td>
                            @if($umkm->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--gray);">Belum ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Products -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Produk Terbaru</h3>
            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>UMKM</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentProducts as $product)
                    <tr>
                        <td>{{ Str::limit($product->name, 25) }}</td>
                        <td>{{ $product->umkm->name }}</td>
                        <td>{{ $product->formatted_price }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--gray);">Belum ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('statsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(collect($monthlyStats)->pluck('month')) !!},
            datasets: [{
                label: 'UMKM',
                data: {!! json_encode(collect($monthlyStats)->pluck('umkm')) !!},
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Produk',
                data: {!! json_encode(collect($monthlyStats)->pluck('products')) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush
@endsection
