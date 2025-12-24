@extends('admin.layouts.app')

@section('title', 'Edit UMKM')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit UMKM: {{ $umkm->name }}</h3>
        <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">
            <i class="ri-arrow-left-line"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 1rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.umkm.update', $umkm) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label class="form-label">Pemilik <span style="color: var(--danger);">*</span></label>
                    <select name="user_id" class="form-control" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $umkm->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama UMKM <span style="color: var(--danger);">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $umkm->name) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat <span style="color: var(--danger);">*</span></label>
                <textarea name="address" class="form-control" required>{{ old('address', $umkm->address) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $umkm->phone) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $umkm->email) }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control">{{ old('description', $umkm->description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Logo</label>
                @if($umkm->logo)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ $umkm->logo_url }}" style="max-width: 150px; border-radius: 0.5rem;">
                    </div>
                @endif
                <input type="file" name="logo" class="form-control" accept="image/*">
                <small style="color: var(--gray);">Format: JPG, PNG, GIF. Maks: 2MB. Kosongkan jika tidak ingin mengubah.</small>
            </div>

            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $umkm->is_active) ? 'checked' : '' }}>
                    <span>Aktif</span>
                </label>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line"></i> Update
                </button>
                <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
