@extends('owner.layouts.app')
@section('title', 'Edit UMKM')
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit: {{ $umkm->name }}</h3><a href="{{ route('owner.umkm.index') }}" class="btn btn-secondary"><i class="ri-arrow-left-line"></i> Kembali</a></div>
    <div class="card-body">
        @if($errors->any())<div class="alert alert-error"><ul style="margin: 0; padding-left: 1rem;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('owner.umkm.update', $umkm) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-group"><label class="form-label">Nama UMKM *</label><input type="text" name="name" class="form-control" value="{{ old('name', $umkm->name) }}" required></div>
            <div class="form-group"><label class="form-label">Alamat *</label><textarea name="address" class="form-control" required>{{ old('address', $umkm->address) }}</textarea></div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group"><label class="form-label">Telepon</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $umkm->phone) }}"></div>
                <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $umkm->email) }}"></div>
            </div>
            <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description', $umkm->description) }}</textarea></div>
            <div class="form-group"><label class="form-label">Logo</label>@if($umkm->logo)<div style="margin-bottom: 1rem;"><img src="{{ $umkm->logo_url }}" style="max-width: 150px; border-radius: 0.5rem;"></div>@endif<input type="file" name="logo" class="form-control" accept="image/*"></div>
            <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> Update</button>
        </form>
    </div>
</div>
@endsection
