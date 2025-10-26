@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Edit Peminjaman</h4>
        </div>
        <div class="card-body">

            <form action="{{ route('admin.loans.update', $loan->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama Peminjam --}}
                <div class="mb-3">
                    <label for="user_id" class="form-label">Nama Peminjam</label>
                    <select name="user_id" class="form-control">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $user->id == $loan->user_id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Judul Buku --}}
                <div class="mb-3">
                    <label for="book_id" class="form-label">Judul Buku</label>
                    <select name="book_id" class="form-control">
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" {{ $book->id == $loan->book_id ? 'selected' : '' }}>
                                {{ $book->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Peminjaman --}}
                <div class="mb-3">
                    <label for="status" class="form-label">Status Peminjaman</label>
                    <select name="status" class="form-control">
                        <option value="dipinjam" {{ $loan->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ $loan->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.loans.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
