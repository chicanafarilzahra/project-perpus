@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 450px; width: 100%;">
        <div class="card-body p-4">
            <h3 class="text-center mb-4 fw-bold">Daftar Akun</h3>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                {{-- Nama --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>

                {{-- NIS --}}
                <div class="mb-3">
                    <label for="nis" class="form-label">NIS (untuk siswa)</label>
                    <input type="text" id="nis" name="nis" class="form-control" value="{{ old('nis') }}">
                    @error('nis')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- NIP --}}
                <div class="mb-4">
                    <label for="nip" class="form-label">NIP (untuk guru)</label>
                    <input type="text" id="nip" name="nip" class="form-control" value="{{ old('nip') }}">
                    @error('nip')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Tombol Daftar --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-semibold py-2">Daftar</button>
                </div>
            </form>

            <p class="text-center mt-3 mb-0">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Login di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
