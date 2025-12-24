@extends('owner.layouts.app')
@section('title', 'UMKM Saya')
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar UMKM Saya</h3>
        <a href="{{ route('owner.umkm.create') }}" class="btn btn-primary"><i class="ri-add-line"></i> Tambah UMKM</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead><tr><th>Logo</th><th>Nama</th><th>Alamat</th><th>Produk</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($umkm as $item)
                <tr>
                    <td><div style="width: 50px; height: 50px; border-radius: 0.5rem; overflow: hidden; background: var(--gray-light); display: flex; align-items: center; justify-content: center;">@if($item->logo)<img src="{{ $item->logo_url }}" style="width: 100%; height: 100%; object-fit: cover;">@else<i class="ri-store-2-line"></i>@endif</div></td>
                    <td><strong>{{ $item->name }}</strong></td>
                    <td>{{ Str::limit($item->address, 30) }}</td>
                    <td><span class="badge badge-primary">{{ $item->products_count }}</span></td>
                    <td>@if($item->is_active)<span class="badge badge-success">Aktif</span>@else<span class="badge badge-danger">Nonaktif</span>@endif</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('owner.umkm.edit', $item) }}" class="btn btn-sm btn-warning"><i class="ri-pencil-line"></i></a>
                            <form action="{{ route('owner.umkm.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-danger"><i class="ri-delete-bin-line"></i></button></form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; padding: 3rem; color: var(--gray);"><i class="ri-store-2-line" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>Belum ada UMKM</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $umkm->links() }}
@endsection
