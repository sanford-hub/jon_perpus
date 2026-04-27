@extends('layouts.app')

@section('title', 'Daftar Buku - Sistem Perpustakaan')

@section('content')
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 2rem;">
            <div>
                <p style="margin: 0 0 0.5rem; color: #4b5563; font-size: 0.95rem; letter-spacing: 0.08em; text-transform: uppercase;">Koleksi Buku</p>
                <h2 style="margin: 0; font-size: 2.25rem;">Temukan buku favoritmu</h2>
                <p style="margin: 0.75rem 0 0; color: #6b7280; max-width: 720px; line-height: 1.7;">Jelajahi koleksi buku lengkap kami dengan tampilan yang lebih segar dan mudah dibaca. Pilih buku, lihat detail, dan pinjam dengan cepat.</p>
            </div>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('books.create') }}" class="btn btn-primary" style="padding: 0.95rem 1.5rem; font-weight: 600; border-radius: 999px;">+ Tambah Buku</a>
            @endif
        </div>

        @if ($books->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                @foreach ($books as $book)
                    <div style="background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%); border-radius: 24px; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08); overflow: hidden; transition: transform 0.25s ease, box-shadow 0.25s ease;">
                        <div style="position: relative;">
                            <img
                                src="{{ $book->cover_image ?: 'https://via.placeholder.com/420x560?text=Sampul+Buku' }}"
                                alt="Sampul {{ $book->title }}"
                                style="width: 100%; height: 340px; object-fit: cover; display: block;"
                                onerror="this.onerror=null;this.src='https://via.placeholder.com/420x560?text=Sampul+Buku'"
                            >
                            <div style="position: absolute; top: 1rem; left: 1rem; background: rgba(15, 23, 42, 0.8); color: #fff; padding: 0.45rem 0.85rem; border-radius: 999px; font-size: 0.85rem; font-weight: 600;">
                                {{ $book->availableCopies() > 0 ? 'Tersedia' : 'Habis' }}
                            </div>
                            <div style="position: absolute; top: 1rem; right: 1rem; background: rgba(255, 255, 255, 0.9); color: #111827; padding: 0.45rem 0.85rem; border-radius: 999px; font-size: 0.85rem; font-weight: 600;">
                                {{ $book->quantity }} Stok
                            </div>
                        </div>
                        <div style="padding: 1.5rem;">
                            <h3 style="margin: 0 0 0.75rem; font-size: 1.25rem; line-height: 1.3;">{{ $book->title }}</h3>
                            <p style="margin: 0 0 0.75rem; color: #4b5563; font-size: 0.95rem;">{{ $book->author }} • {{ $book->publisher }}</p>
                            <p style="margin: 0 0 1rem; color: #6b7280; font-size: 0.94rem; line-height: 1.6; min-height: 3.6rem;">{{ \Illuminate\Support\Str::limit($book->description ?: 'Deskripsi buku belum tersedia.', 110) }}</p>

                            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.75rem; margin-bottom: 1.25rem;">
                                <span style="background: #eef2ff; color: #4338ca; padding: 0.75rem 1rem; border-radius: 16px; font-size: 0.88rem; font-weight: 600;">ISBN: {{ $book->isbn }}</span>
                                <span style="background: #ecfdf5; color: #166534; padding: 0.75rem 1rem; border-radius: 16px; font-size: 0.88rem; font-weight: 600;">Tahun: {{ $book->year_published }}</span>
                            </div>

                            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                                <a href="{{ route('books.show', $book) }}" class="btn btn-secondary btn-small" style="flex: 1 1 120px; background: #f8fafc; color: #111827; border: 1px solid #e5e7eb;">Detail</a>
                                @if($book->availableCopies() > 0)
                                    <button class="btn btn-success btn-small" style="flex: 1 1 120px; background: #22c55e; color: white;" onclick="openBorrowModal({{ $book->id }}, '{{ $book->title }}')">Pinjam</button>
                                @else
                                    <button class="btn btn-secondary btn-small" style="flex: 1 1 120px; background: #e5e7eb; color: #6b7280; cursor: not-allowed;" disabled>Habis</button>
                                @endif
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('books.edit', $book) }}" class="btn btn-primary btn-small" style="flex: 1 1 120px; background: #3b82f6; color: white;">Edit</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination" style="margin-top: 2rem; display: flex; justify-content: center;">
                {{ $books->links() }}
            </div>
        @else
            <div style="background: #f8fafc; border: 1px dashed #c7d2fe; padding: 2rem; border-radius: 22px; text-align: center;">
                <p style="font-size: 1.15rem; margin-bottom: 0.75rem; color: #334155;">Belum ada buku yang ditambahkan.</p>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('books.create') }}" class="btn btn-primary" style="padding: 0.95rem 1.5rem; font-weight: 600; border-radius: 999px;">Tambah Buku Pertama Anda</a>
                @endif
            </div>
        @endif
    </div>

    <!-- Modal Pinjam Buku -->
    <div id="borrowModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.5); z-index: 1000;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 2rem; border-radius: 20px; width: 90%; max-width: 520px; box-shadow: 0 24px 64px rgba(15, 23, 42, 0.18);">
            <h3 style="margin-top: 0; font-size: 1.6rem;">Pinjam Buku</h3>
            <p id="borrowBookTitle" style="color: #475569; margin-bottom: 1.5rem;"></p>
            <form id="borrowForm" method="POST">
                @csrf
                <div style="margin-bottom: 1rem;">
                    <label for="loan_date" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #334155;">Tanggal Pinjam:</label>
                    <input type="date" id="loan_date" name="loan_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #cbd5e1; border-radius: 16px; background: #f8fafc;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label for="due_date" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #334155;">Tanggal Pengembalian:</label>
                    <input type="date" id="due_date" name="due_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #cbd5e1; border-radius: 16px; background: #f8fafc;">
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 0.75rem; flex-wrap: wrap;">
                    <button type="button" onclick="closeBorrowModal()" class="btn" style="background-color: #64748b; color: white; padding: 0.85rem 1.25rem; border-radius: 14px;">Batal</button>
                    <button type="submit" class="btn" style="background-color: #10b981; color: white; padding: 0.85rem 1.25rem; border-radius: 14px;">Pinjam</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openBorrowModal(bookId, bookTitle) {
            document.getElementById('borrowBookTitle').textContent = 'Judul: ' + bookTitle;
            document.getElementById('borrowForm').action = '/books/' + bookId + '/borrow';
            document.getElementById('borrowModal').style.display = 'block';
        }

        function closeBorrowModal() {
            document.getElementById('borrowModal').style.display = 'none';
        }

        document.getElementById('loan_date').addEventListener('change', function() {
            const loanDate = new Date(this.value);
            const dueDateInput = document.getElementById('due_date');

            if (loanDate) {
                const minDueDate = new Date(loanDate);
                minDueDate.setDate(minDueDate.getDate() + 1);

                const minDueDateString = minDueDate.toISOString().split('T')[0];
                dueDateInput.min = minDueDateString;

                if (dueDateInput.value && new Date(dueDateInput.value) < minDueDate) {
                    dueDateInput.value = minDueDateString;
                }
            }
        });

        window.onclick = function(event) {
            const modal = document.getElementById('borrowModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
@endsection
