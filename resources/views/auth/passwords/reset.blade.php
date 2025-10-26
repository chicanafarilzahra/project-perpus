@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Reset Password</h3>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email">Alamat Email</label>
            <input type="email" name="email" id="email" class="form-control"
                   value="{{ old('email') }}" required autofocus>
        </div>

        <div class="mb-3">
            <label for="password">Password Baru</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password-confirm">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password-confirm"
                   class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Reset Password</button>
    </form>
</div>
@endsection
