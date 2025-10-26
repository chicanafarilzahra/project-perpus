@extends('layouts.siswa')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4 text-primary">📚 Dashboard Siswa</h2>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-primary text-white text-center p-3 rounded-4">
                <h3>{{ $totalBooks }}</h3>
                <p class="mb-0">Total Buku</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-success text-white text-center p-3 rounded-4">
                <h3>{{ $availableBooks }}</h3>
                <p class="mb-0">Buku Tersedia</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-warning text-white text-center p-3 rounded-4">
                <h3>{{ $activeLoans }}</h3>
                <p class="mb-0">Sedang Dipinjam</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-info text-white text-center p-3 rounded-4">
                <h3>{{ $totalLoans }}</h3>
                <p class="mb-0">Total Peminjaman</p>
            </div>
        </div>
    </div>

    {{-- Buku Terbaru --}}
    <h4 class="fw-semibold mb-3"><i class="bi bi-stars"></i> Buku Terbaru</h4>
    <div class="row g-3">
        @forelse($latestBooks as $book)
            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100 rounded-4">
                    <img src="{{ asset('storage/covers/' . $book->cover) }}" 
                         alt="{{ $book->judul }}" 
                         class="card-img-top rounded-top-4"
                         style="height: 180px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h6 class="fw-bold text-dark">{{ $book->judul }}</h6>
                        <p class="text-muted small mb-0">{{ $book->penulis }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted text-center">Belum ada buku terbaru.</p>
        @endforelse
    </div>
</div>
@endsection
