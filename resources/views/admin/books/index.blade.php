@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-book"></i> Kelola Buku
        </h3>
        <a href="{{ route('admin.books.create') }}" class="btn btn-success shadow-sm">
            Tambah Buku
        </a>
    </div>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Form Pencarian --}}
    <form action="{{ route('admin.books.index') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control shadow-sm"
                   placeholder="Cari berdasarkan judul, penulis, tahun, atau ISBN..."
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    {{-- Daftar Buku --}}
    <div class="row">
        @forelse($books as $book)
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-zoom">

                    {{-- Cover Buku --}}
                    @if ($book->cover && file_exists(public_path('storage/covers/' . $book->cover)))
                        <img src="{{ asset('storage/covers/' . $book->cover) }}"
                             alt="{{ $book->judul }}"
                             class="card-img-top"
                             style="height: 250px; object-fit: cover;">
                    @else
                        <img src="{{ asset('images/no-cover.png') }}"
                             alt="No Cover"
                             class="card-img-top"
                             style="height: 250px; object-fit: cover;">
                    @endif

                    <div class="card-body text-center">
                        <h5 class="fw-bold text-dark">{{ $book->judul }}</h5>
                        <p class="text-muted mb-1"> {{ $book->penulis }}</p>
                        <p class="small text-secondary"> {{ $book->tahun }}</p>
                        @if($book->isbn)
                            <p class="small text-secondary">ISBN: {{ $book->isbn }}</p>
                        @endif
                        @if($book->stok > 0)
                            <span class="badge bg-success mb-2">Tersedia ({{ $book->stok }})</span>
                        @else
                            <span class="badge bg-danger mb-2">Habis</span>
                        @endif
                    </div>

                    <div class="card-footer bg-white d-flex justify-content-between">
                        <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-warning">
                            Edit
                        </a>
                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin mau hapus buku ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted">
                <p>Tidak ada buku ditemukan.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- Style tambahan --}}
<style>
.hover-zoom img {
    transition: transform 0.3s ease;
}
.hover-zoom:hover img {
    transform: scale(1.05);
}
</style>
@endsection
