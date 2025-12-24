@extends('admin.layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $product->name }}</h3>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning"><i class="ri-pencil-line"></i> Edit</a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary"><i class="ri-arrow-left-line"></i> Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem;">
            <!-- Images -->
            <div>
                @if($product->images->count() > 0)
                    <div style="border-radius: 1rem; overflow: hidden; margin-bottom: 1rem;">
                        <img src="{{ $product->images->first()->url }}" style="width: 100%; height: 300px; object-fit: cover;">
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem;">
                        @foreach($product->images->skip(1) as $image)
                            <div style="border-radius: 0.5rem; overflow: hidden; height: 60px;">
                                <img src="{{ $image->url }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="height: 300px; background: var(--gray-light); border-radius: 1rem; display: flex; align-items: center; justify-content: center;">
                        <i class="ri-image-line" style="font-size: 4rem; color: var(--gray);"></i>
                    </div>
                @endif
            </div>

            <!-- Info -->
            <div>
                <div style="margin-bottom: 1rem;">
                    @foreach($product->categories as $cat)
                        <span class="badge badge-primary">{{ $cat->name }}</span>
                    @endforeach
                    @if($product->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </div>

                <h2 style="font-size: 1.75rem; margin-bottom: 0.5rem;">{{ $product->formatted_price }}</h2>
                <p style="color: var(--gray); margin-bottom: 2rem;">Stok: {{ $product->stock }} unit</p>

                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 0.75rem 0; width: 120px; color: var(--gray);">UMKM</td>
                        <td style="padding: 0.75rem 0;"><a href="{{ route('admin.umkm.show', $product->umkm) }}" style="color: var(--primary);">{{ $product->umkm->name }}</a></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; color: var(--gray);">Deskripsi</td>
                        <td style="padding: 0.75rem 0;">{{ $product->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 0.75rem 0; color: var(--gray);">Dibuat</td>
                        <td style="padding: 0.75rem 0;">{{ $product->created_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
