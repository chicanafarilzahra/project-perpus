@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Form Peminjaman Buku</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Judul</label>
    <input type="text" name="judul" required>

    <label>Penulis</label>
    <input type="text" name="penulis" required>

    <label>Tahun</label>
    <input type="number" name="tahun" required>

    <label>Stok</label>
    <input type="number" name="stok" required>

    <label>Cover</label>
    <input type="file" name="cover">

    <button type="submit">Simpan</button>
</form>
</div>
@endsection
