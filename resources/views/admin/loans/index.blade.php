@extends('layouts.app')

@section('title', 'Kelola Peminjaman Buku - Admin Panel')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2>Kelola Peminjaman Buku</h2>
            <p style="color: #6c757d; margin: 0;">Pantau dan kelola semua permintaan peminjaman buku</p>
        </div>
        <div style="text-align: right;">
            <p style="margin: 0; color: #6c757d; font-size: 0.9rem;">Data per: {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 1rem; text-align: center;">
            <h4 style="margin: 0; color: #856404;">Menunggu Persetujuan</h4>
            <p style="font-size: 2rem; font-weight: bold; margin: 0.5rem 0; color: #856404;">
                {{ $loans->where('status', 'pending')->count() }}
            </p>
        </div>
        <div style="background: #d1ecf1; border: 1px solid #bee5eb; border-radius: 8px; padding: 1rem; text-align: center;">
            <h4 style="margin: 0; color: #0c5460;">Disetujui</h4>
            <p style="font-size: 2rem; font-weight: bold; margin: 0.5rem 0; color: #0c5460;">
                {{ $loans->where('status', 'approved')->count() }}
            </p>
        </div>
        <div style="background: #cce7ff; border: 1px solid #99d6ff; border-radius: 8px; padding: 1rem; text-align: center;">
            <h4 style="margin: 0; color: #004085;">Sedang Dipinjam</h4>
            <p style="font-size: 2rem; font-weight: bold; margin: 0.5rem 0; color: #004085;">
                {{ $loans->where('status', 'borrowed')->count() }}
            </p>
        </div>
        <div style="background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 8px; padding: 1rem; text-align: center;">
            <h4 style="margin: 0; color: #721c24;">Terlambat</h4>
            <p style="font-size: 2rem; font-weight: bold; margin: 0.5rem 0; color: #721c24;">
                {{ $loans->whereIn('status', ['borrowed', 'overdue'])->filter(fn($loan) => $loan->isOverdue())->count() }}
            </p>
        </div>
        <div style="background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 1rem; text-align: center;">
            <h4 style="margin: 0; color: #856404;">Total Denda</h4>
            <p style="font-size: 1.5rem; font-weight: bold; margin: 0.5rem 0; color: #856404;">
                Rp {{ number_format($loans->sum(fn($loan) => $loan->current_fine ?? $loan->fine)) }}
            </p>
        </div>
    </div>

    <!-- Filter Section -->
    <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
        @if(request('status') || request('search'))
            <div style="margin-bottom: 1rem; padding: 0.5rem; background: #e9ecef; border-radius: 4px;">
                <strong>Filter Aktif:</strong>
                @if(request('status'))
                    Status: {{ ucfirst(request('status')) }}
                @endif
                @if(request('search'))
                    @if(request('status')) | @endif
                    Pencarian: "{{ request('search') }}"
                @endif
                <span style="float: right; color: #6c757d;">Menampilkan {{ $loans->count() }} data</span>
            </div>
        @endif
        <form method="GET" style="display: flex; gap: 1rem; align-items: center;">
            <div>
                <label for="status_filter" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Filter Status:</label>
                <select name="status" id="status_filter" style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="borrowed" {{ request('status') === 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <div>
                <label for="search" style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Cari:</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nama peminjam atau judul buku" style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; width: 250px;">
            </div>
            <div style="align-self: flex-end;">
                <button type="submit" class="btn" style="background-color: #007bff; color: white;">Filter</button>
                <a href="{{ route('admin.loans') }}" class="btn" style="background-color: #6c757d; color: white; margin-left: 0.5rem;">Reset</a>
            </div>
        </form>
    </div>

    @if($loans->count() > 0)
        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Peminjam</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Judul Buku</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Tanggal Pinjam</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Tanggal Jatuh Tempo</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Tanggal Dikembalikan</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Lama Pinjam</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Status</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Denda</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                    <tr>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">{{ $loan->user->name }}</td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">{{ $loan->book->title }}</td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">{{ $loan->loan_date->format('d/m/Y') }}</td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                            {{ $loan->due_date->format('d/m/Y') }}
                            <div style="font-size: 0.8rem; color: #6c757d;">
                                Durasi: {{ $loan->loan_date->diffInDays($loan->due_date) }} hari
                            </div>
                            @if(in_array($loan->status, ['borrowed', 'approved']) && !$loan->isOverdue())
                                @php $daysLeft = now()->diffInDays($loan->due_date, false); @endphp
                                @if($daysLeft >= 0)
                                    <div style="font-size: 0.8rem; color: {{ $daysLeft <= 1 ? '#dc3545' : '#28a745' }};">
                                        {{ $daysLeft }} hari lagi
                                    </div>
                                @endif
                            @endif
                        </td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                            @if($loan->return_date)
                                {{ $loan->return_date->format('d/m/Y') }}
                                @if($loan->return_date > $loan->due_date)
                                    <div style="font-size: 0.8rem; color: #dc3545;">
                                        Terlambat {{ $loan->due_date->diffInDays($loan->return_date) }} hari
                                    </div>
                                @else
                                    <div style="font-size: 0.8rem; color: #28a745;">Tepat waktu</div>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                            @if(in_array($loan->status, ['borrowed', 'overdue', 'returned']))
                                @php
                                    $endDate = $loan->return_date ?? now();
                                    $daysBorrowed = $loan->loan_date->diffInDays($endDate);
                                @endphp
                                {{ $daysBorrowed }} hari
                                @if($loan->status === 'returned')
                                    <div style="font-size: 0.8rem; color: #6c757d;">(sudah dikembalikan)</div>
                                @elseif($loan->isOverdue())
                                    <div style="font-size: 0.8rem; color: #dc3545;">(melebihi batas)</div>
                                @else
                                    <div style="font-size: 0.8rem; color: #007bff;">(sedang berlangsung)</div>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                            @if($loan->status === 'pending')
                                <span style="color: #ffc107;">Menunggu Persetujuan</span>
                            @elseif($loan->status === 'approved')
                                <span style="color: #17a2b8;">Disetujui - Belum Diambil</span>
                            @elseif($loan->status === 'borrowed')
                                @if($loan->isOverdue())
                                    <span style="color: #dc3545;">Dipinjam - Terlambat</span>
                                @else
                                    <span style="color: #007bff;">Dipinjam</span>
                                @endif
                            @elseif($loan->status === 'returned')
                                <span style="color: #28a745;">Dikembalikan</span>
                            @elseif($loan->status === 'rejected')
                                <span style="color: #dc3545;">Ditolak</span>
                            @elseif($loan->status === 'overdue')
                                <span style="color: #dc3545;">Terlambat {{ now()->diffInDays($loan->due_date) }} hari</span>
                            @endif
                        </td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                            @php $fineAmount = $loan->current_fine ?? $loan->fine; @endphp
                            @if($fineAmount > 0)
                                Rp {{ number_format($fineAmount) }}
                                @if($loan->isOverdue())
                                    <div style="font-size: 0.8rem; color: #856404;">
                                        {{ now()->diffInDays($loan->due_date) }} hari × Rp 1.000
                                    </div>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                            @if($loan->status === 'pending')
                                <div style="display: flex; gap: 0.5rem;">
                                    <form action="{{ route('admin.loans.approve', $loan) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn" style="background-color: #28a745; color: white; padding: 0.25rem 0.5rem; font-size: 0.8rem;">Setujui</button>
                                    </form>
                                    <form action="{{ route('admin.loans.reject', $loan) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" style="background-color: #dc3545; color: white; padding: 0.25rem 0.5rem; font-size: 0.8rem;" onclick="return confirm('Yakin ingin menolak peminjaman ini?')">Tolak</button>
                                    </form>
                                </div>
                            @else
                                <span style="color: #6c757d; font-style: italic;">
                                    @if($loan->status === 'approved')
                                        Menunggu diambil
                                    @elseif($loan->status === 'returned')
                                        Selesai
                                    @elseif($loan->status === 'rejected')
                                        Ditolak
                                    @elseif($loan->status === 'overdue')
                                        Perlu dikembalikan
                                    @else
                                        -
                                    @endif
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 8px;">
            <p style="margin: 0; text-align: center; color: #6c757d;">
                Menampilkan <strong>{{ $loans->count() }}</strong> data peminjaman
                @if(request('status') || request('search'))
                    (dari total keseluruhan)
                @endif
            </p>
        </div>
    @else
        <div style="text-align: center; padding: 3rem; background: #f8f9fa; border-radius: 8px;">
            <p style="font-size: 1.1rem; margin-bottom: 1rem; color: #6c757d;">
                @if(request('status') || request('search'))
                    Tidak ada data peminjaman yang sesuai dengan filter.
                @else
                    Belum ada data peminjaman.
                @endif
            </p>
            @if(request('status') || request('search'))
                <a href="{{ route('admin.loans') }}" class="btn" style="background-color: #007bff; color: white;">Tampilkan Semua Data</a>
            @endif
        </div>
    @endif
</div>
@endsection