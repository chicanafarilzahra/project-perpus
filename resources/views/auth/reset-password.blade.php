@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header text-center fw-bold">Reset Password</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" type="email" class="form-control" name="email" value="{{ request('email') }}" required autofocus>
                        </div>

                        <div class="mb-3">
    <label for="password" class="form-label">Password Baru</label>
    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
    @error('password')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
</div>

                        <button type="submit" class="btn btn-success w-100">Reset Password</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}">Kembali ke Login</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
