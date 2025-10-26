@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header text-center fw-bold">Lupa Password</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input id="email" type="email" class="form-control" name="email" required autofocus>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Kirim Link Reset Password</button>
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
