@extends('layouts.app')

@section('title', 'Dashboard User - Sistem Perpustakaan')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2>Dashboard User</h2>
            <p style="color: #6b7280; margin: 0.5rem 0;">
                👤 Selamat datang, {{ Auth::user()->name }}!
            </p>
        </div>
        <div style="text-align: right;">
            <p style="color: #6b7280; font-size: 0.9rem;">{{ now()->format('l, d F Y') }}</p>
        </div>
    </div>

    <!-- Statistik User -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3>Buku Tersedia</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                {{ \App\Models\Book::sum('quantity') }}
            </p>
            <p style="font-size: 0.9rem; opacity: 0.9; margin-top: 0.5rem;">Total stok buku</p>
        </div>

        <div style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3>Peminjaman Aktif</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                {{ Auth::user()->loans()->whereIn('status', ['approved', 'borrowed'])->count() }}
            </p>
            <p style="font-size: 0.9rem; opacity: 0.9; margin-top: 0.5rem;">Buku yang disetujui/dipinjam</p>
        </div>

        <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3>Total Peminjaman</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                {{ Auth::user()->loans()->count() }}
            </p>
            <p style="font-size: 0.9rem; opacity: 0.9; margin-top: 0.5rem;">Riwayat peminjaman</p>
        </div>

        <div style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3>Denda Aktif</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                Rp {{ number_format(Auth::user()->loans()->where('status', 'overdue')->sum('fine')) }}
            </p>
            <p style="font-size: 0.9rem; opacity: 0.9; margin-top: 0.5rem;">Total denda belum dibayar</p>
        </div>
    </div>

    <!-- Peminjaman Terbaru -->
    <div style="margin-bottom: 3rem;">
        <h3>Peminjaman Terbaru</h3>
        @if(Auth::user()->loans()->count() > 0)
            <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-top: 1rem;">
                @foreach(Auth::user()->loans()->with('book')->latest()->take(3) as $loan)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid #eee;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <img
                                src="{{ $loan->book->cover_image ?: 'https://via.placeholder.com/80x120?text=Buku' }}"
                                alt="Sampul {{ $loan->book->title }}"
                                style="width: 80px; height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb;"
                                onerror="this.onerror=null;this.src='https://via.placeholder.com/80x120?text=Buku'"
                            >
                            <div>
                                <h4 style="margin: 0; font-size: 1.1rem;">{{ $loan->book->title }}</h4>
                                <p style="margin: 0.25rem 0; color: #6b7280; font-size: 0.9rem;">
                                    Dipinjam: {{ $loan->loan_date->format('d/m/Y') }} |
                                    Kembali: {{ $loan->due_date->format('d/m/Y') }}
                                </p>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            @if($loan->status === 'borrowed')
                                <span style="background: #007bff; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem;">Dipinjam</span>
                            @elseif($loan->status === 'returned')
                                <span style="background: #28a745; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem;">Dikembalikan</span>                            @elseif($loan->status === 'approved')
                                <span style="background: #ffc107; color: black; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Disetujui</span>
                            @elseif($loan->status === 'pending')
                                <span style="background: #6c757d; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Menunggu</span>
                            @elseif($loan->status === 'rejected')
                                <span style="background: #dc3545; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Ditolak</span>                            @else
                                <span style="background: #dc3545; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem;">Terlambat</span>
                            @endif
                            @if($loan->fine > 0)
                                <p style="margin: 0.25rem 0; color: #dc3545; font-size: 0.9rem; font-weight: bold;">
                                    Denda: Rp {{ number_format($loan->fine) }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-top: 1rem; text-align: center;">
                <p style="color: #6b7280; margin: 0;">Belum ada riwayat peminjaman</p>
            </div>
        @endif
    </div>

    <!-- Menu Cepat -->
    <div style="margin-top: 2rem;">
        <h3>Menu Cepat</h3>
        <p style="color: #6b7280; margin: 1rem 0;">Pilih halaman yang ingin Anda kunjungi:</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <a href="{{ route('books.index') }}" class="btn btn-primary" style="padding: 1rem; text-align: center; display: block;">
                📚 Lihat Daftar Buku
            </a>
            <a href="{{ route('loans.index') }}" class="btn btn-info" style="padding: 1rem; text-align: center; display: block;">
                📖 Riwayat Peminjaman
            </a>
            <a href="{{ route('books.index') }}" class="btn btn-success" style="padding: 1rem; text-align: center; display: block;">
                ➕ Ajukan Pinjaman
            </a>
        </div>
    </div>
</div>
@endsection