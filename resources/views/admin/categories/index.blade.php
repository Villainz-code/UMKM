@extends('admin.layouts.app')

@section('title', 'Manajemen Kategori')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Kategori</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="ri-add-line"></i> Tambah Kategori
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="filters">
            <input type="text" name="search" class="form-control search-input" placeholder="Cari kategori..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-secondary"><i class="ri-search-line"></i></button>
        </form>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Nama</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td>
                            <div class="stat-icon primary" style="width: 40px; height: 40px;">
                                <i class="ri-{{ $category->icon ?? 'price-tag-3-line' }}"></i>
                            </div>
                        </td>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td>{{ Str::limit($category->description, 50) }}</td>
                        <td><span class="badge badge-primary">{{ $category->products_count }}</span></td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-warning"><i class="ri-pencil-line"></i></a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="ri-delete-bin-line"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 3rem; color: var(--gray);">
                            <i class="ri-price-tag-3-line" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
                            Belum ada kategori
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $categories->links() }}
    </div>
</div>
@endsection
