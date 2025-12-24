@extends('admin.layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $user->name }}</h3>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary"><i class="ri-arrow-left-line"></i> Kembali</a>
    </div>
    <div class="card-body">
        <table style="width: 100%;">
            <tr><td style="padding: 0.75rem 0; width: 150px; color: var(--gray);">Email</td><td>{{ $user->email }}</td></tr>
            <tr><td style="padding: 0.75rem 0; color: var(--gray);">Role</td><td>{{ $user->role === 'admin' ? 'Administrator' : 'UMKM Owner' }}</td></tr>
            <tr><td style="padding: 0.75rem 0; color: var(--gray);">Terdaftar</td><td>{{ $user->created_at->format('d M Y H:i') }}</td></tr>
        </table>
    </div>
</div>

@if($user->umkm->count() > 0)
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header">
        <h3 class="card-title">UMKM ({{ $user->umkm->count() }})</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead><tr><th>Nama</th><th>Produk</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($user->umkm as $umkm)
                <tr>
                    <td>{{ $umkm->name }}</td>
                    <td>{{ $umkm->products->count() }}</td>
                    <td>@if($umkm->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
