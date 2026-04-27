@extends('layouts.app')

@section('title', 'Detail Buku - Sistem Perpustakaan')

@section('content')
    <div class="container" style="max-width: 600px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>{{ $book->title }}</h2>
            @if(Auth::user()->isAdmin())
                <div style="display: flex; gap: 0.5rem;">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-primary btn-small">Edit</a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-small" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </div>
            @endif
        </div>

        <div style="background: #f9fafb; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
            <div style="display: grid; grid-template-columns: 150px 1fr; gap: 2rem; align-items: start;">
                <div>
                    <img
                        src="{{ $book->cover_image ?: 'https://via.placeholder.com/150x220?text=Sampul+Buku' }}"
                        alt="Sampul {{ $book->title }}"
                        style="width: 100%; height: auto; border-radius: 8px; object-fit: cover; border: 1px solid #d1d5db;"
                        onerror="this.onerror=null;this.src='https://via.placeholder.com/150x220?text=Sampul+Buku'"
                    >
                </div>

                <div>
                    <h4 style="color: #6b7280; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 0.5rem;">Pengarang</h4>
                    <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">{{ $book->author }}</p>

                    <h4 style="color: #6b7280; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 0.5rem;">Penerbit</h4>
                    <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">{{ $book->publisher }}</p>

                    <h4 style="color: #6b7280; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 0.5rem;">ISBN</h4>
                    <p style="font-size: 1.1rem; margin-bottom: 1.5rem; font-family: monospace;">{{ $book->isbn }}</p>

                    <h4 style="color: #6b7280; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 0.5rem;">Tahun Terbit</h4>
                    <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">{{ $book->year_published }}</p>

                    <h4 style="color: #6b7280; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 0.5rem;">Stok Tersedia</h4>
                    <p style="font-size: 1.1rem; margin-bottom: 1.5rem;">
                        <span style="display: inline-block; background: #d4edda; color: #155724; padding: 0.5rem 1rem; border-radius: 20px;">
                            {{ $book->quantity }} Eksemplar
                        </span>
                    </p>

                    <h4 style="color: #6b7280; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 0.5rem;">Ditambahkan</h4>
                    <p style="font-size: 1.1rem;">{{ $book->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>

        @if ($book->description)
            <div>
                <h3>Deskripsi</h3>
                <p style="line-height: 1.6; color: #4b5563;">{{ $book->description }}</p>
            </div>
        @endif

        <div style="margin-top: 2rem;">
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        </div>
    </div>
@endsection
