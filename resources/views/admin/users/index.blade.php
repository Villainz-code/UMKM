@extends('admin.layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar User</h3>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="ri-add-line"></i> Tambah User
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="filters">
            <input type="text" name="search" class="form-control search-input" placeholder="Cari user..." value="{{ request('search') }}">
            <select name="role" class="form-control" style="width: 150px;">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="umkm_owner" {{ request('role') == 'umkm_owner' ? 'selected' : '' }}>UMKM Owner</option>
            </select>
            <button type="submit" class="btn btn-secondary"><i class="ri-search-line"></i></button>
        </form>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>UMKM</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        </td>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge badge-danger">Admin</span>
                            @else
                                <span class="badge badge-primary">UMKM Owner</span>
                            @endif
                        </td>
                        <td><span class="badge badge-secondary">{{ $user->umkm_count }}</span></td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning"><i class="ri-pencil-line"></i></a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="ri-delete-bin-line"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 3rem; color: var(--gray);">Belum ada user</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</div>

@push('styles')
<style>
    .user-avatar {
        width: 40px;
        height: 40px;
        background: var(--gradient);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }
</style>
@endpush
@endsection
