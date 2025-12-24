@extends('owner.layouts.app')
@section('title', 'Detail UMKM')
@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ $umkm->name }}</h3><a href="{{ route('owner.umkm.index') }}" class="btn btn-secondary"><i class="ri-arrow-left-line"></i> Kembali</a></div>
    <div class="card-body">
        <table style="width: 100%;">
            <tr><td style="padding: 0.75rem 0; width: 120px; color: var(--gray);">Alamat</td><td>{{ $umkm->address }}</td></tr>
            <tr><td style="padding: 0.75rem 0; color: var(--gray);">Telepon</td><td>{{ $umkm->phone ?? '-' }}</td></tr>
            <tr><td style="padding: 0.75rem 0; color: var(--gray);">Email</td><td>{{ $umkm->email ?? '-' }}</td></tr>
            <tr><td style="padding: 0.75rem 0; color: var(--gray);">Deskripsi</td><td>{{ $umkm->description ?? '-' }}</td></tr>
        </table>
    </div>
</div>
@endsection
