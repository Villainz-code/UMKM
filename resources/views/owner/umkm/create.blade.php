@extends('owner.layouts.app')
@section('title', 'Tambah UMKM')
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Tambah UMKM Baru</h3><a href="{{ route('owner.umkm.index') }}" class="btn btn-secondary"><i class="ri-arrow-left-line"></i> Kembali</a></div>
    <div class="card-body">
        @if($errors->any())<div class="alert alert-error"><ul style="margin: 0; padding-left: 1rem;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('owner.umkm.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group"><label class="form-label">Nama UMKM *</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
            <div class="form-group"><label class="form-label">Alamat *</label><textarea name="address" class="form-control" required>{{ old('address') }}</textarea></div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group"><label class="form-label">Telepon</label><input type="text" name="phone" class="form-control" value="{{ old('phone') }}"></div>
                <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}"></div>
            </div>
            <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description') }}</textarea></div>
            <div class="form-group"><label class="form-label">Logo</label><input type="file" name="logo" class="form-control" accept="image/*"><small style="color: var(--gray);">Format: JPG, PNG, GIF. Maks: 2MB</small></div>
            <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> Simpan</button>
        </form>
    </div>
</div>
@endsection
