@extends('layouts.guru')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-body">
            <h4 class="mb-4 text-primary fw-bold">Tambah Peminjaman (Guru)</h4>

            <form action="{{ route('guru.loans.store') }}" method="POST">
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

                <button type="submit" class="btn btn-primary">Pinjam Buku</button>
                <a href="{{ route('guru.loans.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
