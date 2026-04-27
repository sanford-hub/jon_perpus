@extends('layouts.app')

@section('title', 'Tambah Buku - Sistem Perpustakaan')

@section('content')
    <div class="container" style="max-width: 600px;">
        <h2>Tambah Buku Baru</h2>

        <form action="{{ route('books.store') }}" method="POST" style="margin-top: 2rem;">
            @csrf

            <div class="form-group">
                <label for="title">Judul Buku *</label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    value="{{ old('title') }}"
                    required
                    placeholder="Masukkan judul buku"
                >
                @error('title')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="author">Pengarang *</label>
                <input 
                    type="text" 
                    id="author" 
                    name="author" 
                    value="{{ old('author') }}"
                    required
                    placeholder="Masukkan nama pengarang"
                >
                @error('author')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="publisher">Penerbit *</label>
                <input 
                    type="text" 
                    id="publisher" 
                    name="publisher" 
                    value="{{ old('publisher') }}"
                    required
                    placeholder="Masukkan nama penerbit"
                >
                @error('publisher')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="cover_image">URL Gambar Sampul</label>
                <input 
                    type="url"
                    id="cover_image"
                    name="cover_image"
                    value="{{ old('cover_image') }}"
                    placeholder="Masukkan URL gambar sampul buku"
                >
                @error('cover_image')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="isbn">ISBN *</label>
                <input 
                    type="text" 
                    id="isbn" 
                    name="isbn" 
                    value="{{ old('isbn') }}"
                    required
                    placeholder="Masukkan nomor ISBN"
                >
                @error('isbn')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="year_published">Tahun Terbit *</label>
                    <input 
                        type="number" 
                        id="year_published" 
                        name="year_published" 
                        value="{{ old('year_published', date('Y')) }}"
                        required
                        min="1000"
                        max="{{ date('Y') }}"
                    >
                    @error('year_published')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="quantity">Stok *</label>
                    <input 
                        type="number" 
                        id="quantity" 
                        name="quantity" 
                        value="{{ old('quantity', 1) }}"
                        required
                        min="1"
                    >
                    @error('quantity')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea 
                    id="description" 
                    name="description"
                    placeholder="Masukkan deskripsi buku (opsional)"
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Simpan Buku</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
