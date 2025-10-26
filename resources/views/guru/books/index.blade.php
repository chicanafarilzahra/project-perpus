@extends('layouts.guru')

@section('content')
<div class="container mt-4">
    {{-- 🔹 Header dan Tombol Pencarian --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-2 mb-md-0">
            <i class="bi bi-journal-bookmark"></i> Daftar Buku
        </h3>

        <form method="GET" action="{{ route('guru.books.index') }}" class="d-flex">
            <input type="text" name="search" class="form-control me-2"
                placeholder="Cari judul atau penulis..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-search"></i> Cari
            </button>
        </form>
    </div>

    {{-- 🔹 Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- 🔹 Daftar Buku --}}
    <div class="row g-3">
        @forelse ($books as $book)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-zoom">

                    {{-- ✅ Cover Buku --}}
                    @if($book->cover && file_exists(public_path('storage/covers/' . $book->cover)))
                        <img src="{{ asset('storage/covers/' . $book->cover) }}"
                             alt="{{ $book->judul }}"
                             class="card-img-top" style="height: 200px; object-fit: cover;">
                    @else
                        <img src="{{ asset('images/no-cover.png') }}"
                             alt="No Cover"
                             class="card-img-top" style="height: 200px; object-fit: cover;">
                    @endif

                    {{-- ✅ Informasi Buku --}}
                    <div class="card-body text-center">
                        <h6 class="fw-bold text-dark">{{ $book->judul }}</h6>
                        <p class="text-muted small mb-1">{{ $book->penulis }}</p>
                        <p class="small text-secondary">Tahun: {{ $book->tahun }}</p>

                        {{-- Stok --}}
                        @if($book->stok > 0)
                            <span class="badge bg-success mb-2">Tersedia ({{ $book->stok }})</span>
                        @else
                            <span class="badge bg-danger mb-2">Habis</span>
                        @endif

                        {{-- ✅ Tombol Pinjam --}}
                        <div class="mt-2">
                            @if(in_array($book->id, $borrowedBooks ?? []))
                                <button class="btn btn-secondary btn-sm w-100" disabled>
                                    Sudah Dipinjam
                                </button>
                            @elseif($book->stok > 0)
                                {{-- Form Pinjam Buku --}}
                                <form action="{{ route('guru.loans.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                        <i class="bi bi-journal-plus"></i> Pinjam Buku
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-danger btn-sm w-100" disabled>
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            {{-- 🔹 Jika Tidak Ada Buku --}}
            <div class="col-12 text-center text-muted mt-4">
                <i class="bi bi-emoji-frown fs-1 d-block mb-2"></i>
                <p>Tidak ada buku ditemukan.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- 🔹 Script untuk otomatis hitung tanggal kembali --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[type="date"][name="tanggal_pinjam"]').forEach(function(input) {
        input.addEventListener('change', function() {
            const id = this.id.replace('tanggal_pinjam_', '');
            const tglPinjam = new Date(this.value);
            const tglKembaliInput = document.getElementById('tanggal_kembali_' + id);

            if (!isNaN(tglPinjam)) {
                const tglKembali = new Date(tglPinjam);
                tglKembali.setDate(tglKembali.getDate() + 7);

                const year = tglKembali.getFullYear();
                const month = String(tglKembali.getMonth() + 1).padStart(2, '0');
                const day = String(tglKembali.getDate()).padStart(2, '0');
                tglKembaliInput.value = `${year}-${month}-${day}`;
            } else {
                tglKembaliInput.value = '';
            }
        });
    });
});
</script>

{{-- 🔹 Efek Hover Zoom --}}
<style>
.hover-zoom img {
    transition: transform 0.3s ease;
}
.hover-zoom:hover img {
    transform: scale(1.05);
}
.loan-form {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 8px;
}
</style>
@endsection
