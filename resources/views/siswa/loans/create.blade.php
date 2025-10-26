@extends('layouts.siswa')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-body">
            <h4 class="mb-4 text-primary fw-bold">Tambah Peminjaman</h4>

            <form action="{{ route('siswa.loans.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="book_id" class="form-label">Pilih Buku</label>
                    <select name="book_id" id="book_id" class="form-control" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">{{ $book->judul }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Pinjam Buku</button>
                <a href="{{ route('siswa.loans.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
