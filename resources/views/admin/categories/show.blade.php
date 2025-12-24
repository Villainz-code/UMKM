@extends('admin.layouts.app')

@section('title', 'Detail Kategori')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $category->name }}</h3>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            <i class="ri-arrow-left-line"></i> Kembali
        </a>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Produk</th>
                    <th>UMKM</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($category->products as $product)
                <tr>
                    <td>
                        <div style="width: 50px; height: 50px; border-radius: 0.5rem; overflow: hidden; background: var(--gray-light);">
                            @if($product->images->first())
                                <img src="{{ $product->images->first()->url }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @endif
                        </div>
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->umkm->name ?? '-' }}</td>
                    <td>{{ $product->formatted_price }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: var(--gray);">Belum ada produk</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
