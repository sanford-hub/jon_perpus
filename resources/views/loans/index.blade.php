@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="container">
    <h2>Riwayat Peminjaman Buku</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($loans->count() > 0)
        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
            <thead>
                <tr style="background-color: #f8f9fa;">
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Judul Buku</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Tanggal Pinjam</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Tanggal Kembali</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Status</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Denda</th>
                    <th style="border: 1px solid #dee2e6; padding: 0.75rem;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                    <tr>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">{{ $loan->book->title }}</td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">{{ $loan->loan_date->format('d/m/Y') }}</td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                            @if($loan->return_date)
                                {{ $loan->return_date->format('d/m/Y') }}
                            @else
                                {{ $loan->due_date->format('d/m/Y') }}
                            @endif
                        </td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                            @if($loan->status === 'borrowed')
                                <span style="color: #007bff;">Dipinjam</span>
                            @elseif($loan->status === 'returned')
                                <span style="color: #28a745;">Dikembalikan</span>
                            @elseif($loan->status === 'approved')
                                <span style="color: #ffc107;">Disetujui - Siap Diambil</span>
                            @elseif($loan->status === 'pending')
                                <span style="color: #6c757d;">Menunggu Persetujuan</span>
                            @elseif($loan->status === 'rejected')
                                <span style="color: #dc3545;">Ditolak</span>
                            @else
                                <span style="color: #dc3545;">Terlambat</span>
                            @endif
                        </td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                            @php $fineAmount = $loan->current_fine ?? $loan->fine; @endphp
                            @if($fineAmount > 0)
                                Rp {{ number_format($fineAmount) }}
                                <div style="font-size: 0.8rem; color: #856404; margin-top: 0.25rem;">Denda Rp 1.000/hari terlambat</div>
                            @else
                                -
                            @endif
                        </td>
                        <td style="border: 1px solid #dee2e6; padding: 0.75rem;">
                            @if($loan->status === 'approved')
                                <form action="{{ route('loans.pickup', $loan) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn" style="background-color: #ffc107; color: black;">Ambil Buku</button>
                                </form>
                            @elseif(in_array($loan->status, ['borrowed', 'overdue']))
                                <form action="{{ route('loans.return', $loan) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn" style="background-color: #28a745; color: white;">Kembalikan</button>
                                </form>
                            @else
                                <span style="color: #6c757d;">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; margin-top: 2rem; color: #6c757d;">Anda belum pernah meminjam buku.</p>
    @endif
</div>
@endsection