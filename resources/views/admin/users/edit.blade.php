@extends('layouts.app')

@section('title', 'Edit Role User - Sistem Perpustakaan')

@section('content')
    <div class="container" style="max-width: 500px;">
        <h2>Edit Role User</h2>

        <div style="background: #f9fafb; padding: 1.5rem; border-radius: 8px; margin: 2rem 0;">
            <p style="color: #6b7280; margin-bottom: 1rem;">
                <strong>Nama:</strong> {{ $user->name }}
            </p>
            <p style="color: #6b7280; margin-bottom: 1rem;">
                <strong>Email:</strong> {{ $user->email }}
            </p>
            <p style="color: #6b7280;">
                <strong>Role Saat Ini:</strong> 
                @if($user->role === 'admin')
                    <span style="display: inline-block; background: #ffebee; color: #c62828; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                        👑 Admin
                    </span>
                @else
                    <span style="display: inline-block; background: #e3f2fd; color: #1565c0; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                        👤 User
                    </span>
                @endif
            </p>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="role">Ubah Role Menjadi *</label>
                <select 
                    id="role" 
                    name="role" 
                    required
                    style="cursor: pointer;"
                >
                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>👤 User Biasa</option>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>👑 Admin</option>
                </select>
                @error('role')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Update Role</button>
                <a href="{{ route('admin.users') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
