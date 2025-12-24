@extends('owner.layouts.app')
@section('title', 'Tambah Produk')
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Tambah Produk Baru</h3><a href="{{ route('owner.products.index') }}" class="btn btn-secondary"><i class="ri-arrow-left-line"></i> Kembali</a></div>
    <div class="card-body">
        @if($errors->any())<div class="alert alert-error"><ul style="margin: 0; padding-left: 1rem;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('owner.products.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group"><label class="form-label">UMKM *</label><select name="umkm_id" class="form-control" required><option value="">Pilih UMKM</option>@foreach($umkmList as $umkm)<option value="{{ $umkm->id }}" {{ old('umkm_id') == $umkm->id ? 'selected' : '' }}>{{ $umkm->name }}</option>@endforeach</select></div>
                <div class="form-group"><label class="form-label">Nama Produk *</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
            </div>
            <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description') }}</textarea></div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group"><label class="form-label">Harga *</label><input type="number" name="price" class="form-control" value="{{ old('price', 0) }}" min="0" required></div>
                <div class="form-group"><label class="form-label">Stok *</label><input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" required></div>
            </div>
            <div class="form-group"><label class="form-label">Kategori</label><div style="display: flex; flex-wrap: wrap; gap: 1rem;">@foreach($categories as $category)<label class="form-check"><input type="checkbox" name="categories[]" value="{{ $category->id }}" {{ in_array($category->id, old('categories', [])) ? 'checked' : '' }}><span>{{ $category->name }}</span></label>@endforeach</div></div>
            <div class="form-group"><label class="form-label">Foto Produk (Maks 5)</label><input type="file" name="images[]" class="form-control" accept="image/*" multiple></div>
            <div class="form-group"><label class="form-check"><input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}><span>Aktif</span></label></div>
            <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> Simpan</button>
        </form>
    </div>
</div>
@endsection
