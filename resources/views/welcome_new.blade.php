@extends('layouts.app')

@section('title', 'Sistem Perpustakaan')

@section('content')
    @guest
        <div class="container text-center" style="padding: 4rem 2rem;">
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">📚 Selamat Datang di Sistem Perpustakaan</h1>
            <p style="font-size: 1.1rem; color: #6b7280; margin-bottom: 2rem;">
                Platform manajemen perpustakaan modern untuk mengelola koleksi buku Anda dengan mudah
            </p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin: 3rem 0;">
                <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">🔐 Keamanan</h3>
                    <p style="color: #6b7280;">Autentikasi yang aman untuk melindungi data perpustakaan Anda</p>
                </div>

                <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">📖 Kelola Koleksi</h3>
                    <p style="color: #6b7280;">Tambah, edit, dan hapus buku dengan mudah dan cepat</p>
                </div>

                <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">📊 Statistik</h3>
                    <p style="color: #6b7280;">Pantau informasi koleksi dan stok buku real-time</p>
                </div>
            </div>

            <div style="margin: 3rem 0;">
                <p style="color: #6b7280; margin-bottom: 1.5rem;">Mulai sekarang dengan mendaftar atau masuk ke akun Anda</p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 0.75rem 2rem;">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-success" style="padding: 0.75rem 2rem;">Daftar Akun</a>
                </div>
            </div>
        </div>
    @else
        <div class="container">
            <h2>Selamat kembali, {{ Auth::user()->name }}!</h2>
            <p style="color: #6b7280; margin: 1rem 0;">Kelola koleksi buku perpustakaan Anda dari sini.</p>

            <div style="display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap;">
                <a href="{{ route('books.index') }}" class="btn btn-primary">Lihat Semua Buku</a>
                <a href="{{ route('books.create') }}" class="btn btn-success">Tambah Buku Baru</a>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Ke Dashboard</a>
            </div>
        </div>
    @endguest
@endsection
