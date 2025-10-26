@extends('layouts.siswa')

@section('content')
<div class="container">
    <h3>Edit Buku</h3>

    <form action="{{ route('siswa.books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
        </div>

        <div class="mb-3">
            <label>Penulis</label>
            <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" value="{{ $book->stock }}" required min="0">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('siswa.books.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
