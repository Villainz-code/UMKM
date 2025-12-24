@extends('owner.layouts.app')
@section('title', 'Detail Produk')
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ $product->name }}</h3><a href="{{ route('owner.products.index') }}" class="btn btn-secondary"><i class="ri-arrow-left-line"></i> Kembali</a></div>
    <div class="card-body">
        <div style="display: flex; gap: 2rem;">
            <div style="width: 200px;">@if($product->images->first())<img src="{{ $product->images->first()->url }}" style="width: 100%; border-radius: 0.5rem;">@endif</div>
            <div style="flex: 1;">
                <h2>{{ $product->formatted_price }}</h2>
                <p>Stok: {{ $product->stock }}</p>
                <p>UMKM: {{ $product->umkm->name }}</p>
                <p>{{ $product->description }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
