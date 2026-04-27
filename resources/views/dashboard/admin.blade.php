@extends('layouts.app')

@section('title', 'Dashboard Admin - Sistem Perpustakaan')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2>Dashboard Admin</h2>
            <p style="color: #6b7280; margin: 0.5rem 0;">
                👑 Panel Administrator - {{ Auth::user()->name }}
            </p>
        </div>
        <div style="text-align: right;">
            <p style="color: #6b7280; font-size: 0.9rem;">{{ now()->format('l, d F Y') }}</p>
        </div>
    </div>

    <!-- Statistik Admin -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3>Total Buku</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                {{ \App\Models\Book::count() }}
            </p>
            <p style="font-size: 0.9rem; opacity: 0.9; margin-top: 0.5rem;">Koleksi buku</p>
        </div>

        <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3>Permintaan Peminjaman</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                {{ \App\Models\Loan::where('status', 'pending')->count() }}
            </p>
            <p style="font-size: 0.9rem; opacity: 0.9; margin-top: 0.5rem;">Menunggu persetujuan</p>
        </div>

        <div style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3>Peminjaman Aktif</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                {{ \App\Models\Loan::where('status', 'borrowed')->count() }}
            </p>
            <p style="font-size: 0.9rem; opacity: 0.9; margin-top: 0.5rem;">Buku sedang dipinjam</p>
        </div>

        <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3>Stok Tersedia</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                {{ \App\Models\Book::sum('quantity') - \App\Models\Loan::where('status', 'borrowed')->count() }}
            </p>
            <p style="font-size: 0.9rem; opacity: 0.9; margin-top: 0.5rem;">Buku tersedia</p>
        </div>

        <div style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3>Total Denda</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                Rp {{ number_format(\App\Models\Loan::sum('fine')) }}
            </p>
            <p style="font-size: 0.9rem; opacity: 0.9; margin-top: 0.5rem;">Pendapatan denda</p>
        </div>

        <div style="background: linear-gradient(135deg, #ff6b6b 0%, #ffa500 100%); color: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3>Buku Terlambat</h3>
            <p style="font-size: 2.5rem; font-weight: bold; margin-top: 1rem;">
                {{ \App\Models\Loan::where('status', 'overdue')->count() }}
            </p>
            <p style="font-size: 0.9rem; opacity: 0.9; margin-top: 0.5rem;">Perlu penanganan</p>
        </div>
    </div>

    <!-- Permintaan Peminjaman Terbaru -->
    <div style="margin-bottom: 3rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h3>Permintaan Peminjaman Terbaru</h3>
            <a href="{{ route('admin.loans') }}" class="btn btn-outline-primary">Lihat Semua</a>
        </div>

        @php
            $recentLoans = \App\Models\Loan::with(['user', 'book'])->latest()->take(5)->get();
        @endphp

        @if($recentLoans->count() > 0)
            <div style="background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background-color: #f8f9fa;">
                        <tr>
                            <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Peminjam</th>
                            <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Buku</th>
                            <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Tanggal Pinjam</th>
                            <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Status</th>
                            <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentLoans as $loan)
                            <tr>
                                <td style="border: 1px solid #dee2e6; padding: 0.75rem;">{{ $loan->user->name }}</td>
                                <td style="border: 1px solid #dee2e6; padding: 0.75rem;">{{ $loan->book->title }}</td>
                                <td style="border: 1px solid #dee2e6; padding: 0.75rem;">{{ $loan->loan_date->format('d/m/Y') }}</td>
                                <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                                    @if($loan->status === 'borrowed')
                                        <span style="background: #007bff; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Dipinjam</span>
                                    @elseif($loan->status === 'returned')
                                        <span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Dikembalikan</span>
                                    @else
                                        <span style="background: #dc3545; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Terlambat</span>
                                    @endif
                                </td>
                                <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                                    @if($loan->status === 'borrowed')
                                        <form action="{{ route('admin.loans.approve', $loan) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.loans.reject', $loan) }}" method="POST" style="display: inline; margin-left: 0.5rem;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                                        </form>
                                    @else
                                        <span style="color: #6c757d; font-style: italic;">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center;">
                <p style="color: #6b7280; margin: 0;">Belum ada permintaan peminjaman</p>
            </div>
        @endif
    </div>

    <!-- Menu Cepat Admin -->
    <div style="margin-top: 2rem;">
        <h3>Menu Cepat Admin</h3>
        <p style="color: #6b7280; margin: 1rem 0;">Kelola sistem perpustakaan:</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <a href="{{ route('books.create') }}" class="btn btn-success" style="padding: 1rem; text-align: center; display: block;">
                ➕ Tambah Buku Baru
            </a>
            <a href="{{ route('books.index') }}" class="btn btn-primary" style="padding: 1rem; text-align: center; display: block;">
                📚 Kelola Koleksi Buku
            </a>
            <a href="{{ route('admin.loans') }}" class="btn btn-warning" style="padding: 1rem; text-align: center; display: block;">
                📋 Kelola Peminjaman
            </a>
            <a href="{{ route('admin.users') }}" class="btn btn-danger" style="padding: 1rem; text-align: center; display: block;">
                👥 Kelola Pengguna
            </a>
        </div>
    </div>
</div>
@endsection