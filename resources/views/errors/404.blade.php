@extends('layouts.app')

@section('title', '404 Not Found')

@section('content')
<div class="container text-center mt-5">
    <h1>😢 404</h1>
    <p>Halaman yang kamu cari tidak ditemukan.</p>
    <a href="{{ url()->previous() }}" class="btn btn-primary">Kembali</a>
</div>
@endsection
