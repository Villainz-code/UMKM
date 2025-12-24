@extends('owner.layouts.app')
@section('title', 'Edit Produk')
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit: {{ $product->name }}</h3><a href="{{ route('owner.products.index') }}" class="btn btn-secondary"><i class="ri-arrow-left-line"></i> Kembali</a></div>
    <div class="card-body">
        @if($errors->any())<div class="alert alert-error"><ul style="margin: 0; padding-left: 1rem;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('owner.products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group"><label class="form-label">UMKM *</label><select name="umkm_id" class="form-control" required>@foreach($umkmList as $umkm)<option value="{{ $umkm->id }}" {{ old('umkm_id', $product->umkm_id) == $umkm->id ? 'selected' : '' }}>{{ $umkm->name }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Nama Produk *</label><input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required></div>
            </div>
            <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea></div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group"><label class="form-label">Harga *</label><input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" min="0" required></div>
                <div class="form-group"><label class="form-label">Stok *</label><input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" required></div>
            </div>
            <div class="form-group"><label class="form-label">Kategori</label><div style="display: flex; flex-wrap: wrap; gap: 1rem;">@foreach($categories as $category)<label class="form-check"><input type="checkbox" name="categories[]" value="{{ $category->id }}" {{ in_array($category->id, old('categories', $product->categories->pluck('id')->toArray())) ? 'checked' : '' }}><span>{{ $category->name }}</span></label>@endforeach</div></div>
            @if($product->images->count() > 0)
            <div class="form-group"><label class="form-label">Gambar Saat Ini</label><div class="image-preview">@foreach($product->images as $image)<div class="preview-item">@if($image->is_primary)<span style="position: absolute; bottom: 0.25rem; left: 0.25rem; background: var(--success); color: white; font-size: 0.5rem; padding: 0.125rem 0.25rem; border-radius: 0.25rem;">Utama</span>@endif<img src="{{ $image->url }}"><form action="{{ route('owner.products.images.destroy', [$product, $image]) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button type="submit" class="preview-delete" style="width: 20px; height: 20px; border: none;"><i class="ri-close-line"></i></button></form></div>@endforeach</div></div>
            @endif
            <div class="form-group"><label class="form-label">Tambah Foto Baru</label><input type="file" name="images[]" class="form-control" accept="image/*" multiple></div>
            <div class="form-group"><label class="form-check"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}><span>Aktif</span></label></div>
            <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> Update</button>
        </form>
    </div>
</div>
@endsection
