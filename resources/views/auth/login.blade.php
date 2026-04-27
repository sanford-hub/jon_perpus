@extends('layouts.app')

@section('title', 'Login - Sistem Perpustakaan')

@section('content')
    <div class="container" style="max-width: 400px; margin: 3rem auto;">
        <h2 style="text-align: center; margin-bottom: 2rem;">Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                >
                @error('password')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                Login
            </button>
        </form>

        <p style="text-align: center; margin-top: 1rem;">
            Belum punya akun? <a href="{{ route('register') }}" style="color: #1e40af;">Daftar di sini</a>
        </p>
    </div>
@endsection
