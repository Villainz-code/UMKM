@extends('admin.layouts.app')

@section('title', 'Detail UMKM')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $umkm->name }}</h3>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-warning">
                <i class="ri-pencil-line"></i> Edit
            </a>
            <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">
                <i class="ri-arrow-left-line"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: 200px 1fr; gap: 2rem;">
            <!-- Logo -->
            <div>
                <div style="width: 200px; height: 200px; border-radius: 1rem; overflow: hidden; background: var(--gray-light); display: flex; align-items: center; justify-content: center;">
                    @if($umkm->logo)
                        <img src="{{ $umkm->logo_url }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <i class="ri-store-2-line" style="font-size: 4rem; color: var(--gray);"></i>
                    @endif
                </div>
                <div style="margin-top: 1rem;">
                    @if($umkm->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </div>
            </div>

            <!-- Info -->
            <div>
                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 0.75rem 0; width: 150px; color: var(--gray);">Pemilik</td>
                        <td style="padding: 0.75rem 0;">{{ $umkm->user->name }} ({{ $umkm->user->email }})</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; color: var(--gray);">Alamat</td>
                        <td style="padding: 0.75rem 0;">{{ $umkm->address }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; color: var(--gray);">Telepon</td>
                        <td style="padding: 0.75rem 0;">{{ $umkm->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; color: var(--gray);">Email</td>
                        <td style="padding: 0.75rem 0;">{{ $umkm->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; color: var(--gray);">Deskripsi</td>
                        <td style="padding: 0.75rem 0;">{{ $umkm->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; color: var(--gray);">Dibuat</td>
                        <td style="padding: 0.75rem 0;">{{ $umkm->created_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Products -->
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header">
        <h3 class="card-title">Produk ({{ $umkm->products->count() }})</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($umkm->products as $product)
                <tr>
                    <td>
                        <div style="width: 50px; height: 50px; border-radius: 0.5rem; overflow: hidden; background: var(--gray-light);">
                            @if($product->images->first())
                                <img src="{{ $product->images->first()->url }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @endif
                        </div>
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>
                        @foreach($product->categories as $cat)
                            <span class="badge badge-primary">{{ $cat->name }}</span>
                        @endforeach
                    </td>
                    <td>{{ $product->formatted_price }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        @if($product->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--gray);">Belum ada produk</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
