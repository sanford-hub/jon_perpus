@extends('layouts.app')

@section('title', 'Kelola User - Sistem Perpustakaan')

@section('content')
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>Kelola User</h2>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Kembali</a>
        </div>

        <div style="background: #e3f2fd; padding: 1rem; border-radius: 4px; margin-bottom: 2rem; color: #1565c0;">
            <strong>ℹ️ Info:</strong> Anda hanya bisa melihat dan mengelola user lain. Akun admin Anda tidak bisa diubah dan dihapus.
        </div>

        @if ($users->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $index => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $index }}</td>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->role === 'admin')
                                        <span style="display: inline-block; background: #ffebee; color: #c62828; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                                            👑 Admin
                                        </span>
                                    @else
                                        <span style="display: inline-block; background: #e3f2fd; color: #1565c0; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                                            👤 User
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        @if(auth()->id() !== $user->id)
                                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary btn-small">Edit Role</a>
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-small" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</button>
                                            </form>
                                        @else
                                            <span style="color: #6b7280; font-size: 0.85rem;">
                                                (Akun Anda - tidak bisa diubah)
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $users->links() }}
            </div>
        @else
            <div class="empty-state">
                <p>Tidak ada user yang terdaftar.</p>
            </div>
        @endif
    </div>
@endsection
