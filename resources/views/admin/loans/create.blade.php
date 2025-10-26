@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-plus-circle"></i> Tambah Peminjaman
        </h3>
        <a href="{{ route('admin.loans.index') }}" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Form Tambah Peminjaman --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.loans.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="user_id" class="form-label fw-bold">Pilih Peminjam</label>
                        <select name="user_id" id="user_id" class="form-select" required>
                            <option value="">-- Pilih Peminjam --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ ucfirst($user->role) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="book_id" class="form-label fw-bold">Pilih Buku</label>
                        <select name="book_id" id="book_id" class="form-select" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}">{{ $book->judul }} (Stok: {{ $book->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Tanggal Pinjam (Otomatis hari ini) --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_pinjam" class="form-label fw-bold">Tanggal Pinjam</label>
                        <input type="text" id="tanggal_pinjam_display" class="form-control" value="{{ \Carbon\Carbon::now()->format('d M Y') }}" readonly>
                        <input type="hidden" name="tanggal_pinjam" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                        <small class="text-muted">Tanggal pinjam otomatis diisi dengan tanggal hari ini</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="tanggal_kembali" class="form-label fw-bold">Tanggal Kembali</label>
                        <input type="text" id="tanggal_kembali_display" class="form-control" value="{{ \Carbon\Carbon::now()->addDays(7)->format('d M Y') }}" readonly>
                        <input type="hidden" name="tanggal_kembali" value="{{ \Carbon\Carbon::now()->addDays(7)->format('Y-m-d') }}">
                        <small class="text-muted">Tanggal kembali otomatis 7 hari dari tanggal pinjam</small>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Simpan Peminjaman
                    </button>
                    <a href="{{ route('admin.loans.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
