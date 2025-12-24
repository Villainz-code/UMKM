@extends('owner.layouts.app')
@section('title', 'Produk Saya')
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Produk Saya</h3>
        <a href="{{ route('owner.products.create') }}" class="btn btn-primary"><i class="ri-add-line"></i> Tambah Produk</a>
    </div>
    <div class="card-body">
        <form method="GET" class="filters">
            <input type="text" name="search" class="form-control" style="width: 250px;" placeholder="Cari produk..." value="{{ request('search') }}">
            <select name="umkm_id" class="form-control" style="width: 200px;">
                <option value="">Semua UMKM</option>
                @foreach($umkmList as $umkm)
                    <option value="{{ $umkm->id }}" {{ request('umkm_id') == $umkm->id ? 'selected' : '' }}>{{ $umkm->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary"><i class="ri-search-line"></i></button>
        </form>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Gambar</th><th>Nama</th><th>UMKM</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td><div style="width: 60px; height: 60px; border-radius: 0.5rem; overflow: hidden; background: var(--gray-light);">@if($product->images->first())<img src="{{ $product->images->first()->url }}" style="width: 100%; height: 100%; object-fit: cover;">@endif</div></td>
                        <td><strong>{{ Str::limit($product->name, 30) }}</strong></td>
                        <td>{{ $product->umkm->name }}</td>
                        <td>{{ $product->formatted_price }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>@if($product->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('owner.products.edit', $product) }}" class="btn btn-sm btn-warning"><i class="ri-pencil-line"></i></a>
                                <form action="{{ route('owner.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger"><i class="ri-delete-bin-line"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align: center; padding: 3rem; color: var(--gray);"><i class="ri-shopping-bag-line" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>Belum ada produk</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </div>
</div>
@endsection
