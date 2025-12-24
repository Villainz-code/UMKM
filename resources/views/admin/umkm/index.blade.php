@extends('admin.layouts.app')

@section('title', 'Manajemen UMKM')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar UMKM</h3>
        <a href="{{ route('admin.umkm.create') }}" class="btn btn-primary">
            <i class="ri-add-line"></i> Tambah UMKM
        </a>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" class="filters">
            <input type="text" name="search" class="form-control search-input" placeholder="Cari UMKM..." value="{{ request('search') }}">
            <select name="status" class="form-control" style="width: 150px;">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="btn btn-secondary"><i class="ri-search-line"></i></button>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Nama</th>
                        <th>Pemilik</th>
                        <th>Kontak</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($umkm as $item)
                    <tr>
                        <td>
                            <div style="width: 50px; height: 50px; border-radius: 0.5rem; overflow: hidden; background: var(--gray-light); display: flex; align-items: center; justify-content: center;">
                                @if($item->logo)
                                    <img src="{{ $item->logo_url }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="ri-store-2-line" style="font-size: 1.5rem; color: var(--gray);"></i>
                                @endif
                            </div>
                        </td>
                        <td>
                            <strong>{{ $item->name }}</strong>
                            <div style="font-size: 0.8125rem; color: var(--gray);">{{ Str::limit($item->address, 30) }}</div>
                        </td>
                        <td>{{ $item->user->name }}</td>
                        <td>
                            @if($item->phone)
                                <i class="ri-phone-line"></i> {{ $item->phone }}
                            @endif
                        </td>
                        <td><span class="badge badge-primary">{{ $item->products_count }}</span></td>
                        <td>
                            @if($item->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.umkm.show', $item) }}" class="btn btn-sm btn-secondary"><i class="ri-eye-line"></i></a>
                                <a href="{{ route('admin.umkm.edit', $item) }}" class="btn btn-sm btn-warning"><i class="ri-pencil-line"></i></a>
                                <form action="{{ route('admin.umkm.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus UMKM ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="ri-delete-bin-line"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 3rem; color: var(--gray);">
                            <i class="ri-store-2-line" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
                            Belum ada data UMKM
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $umkm->links() }}
    </div>
</div>
@endsection
