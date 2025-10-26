@extends('layouts.siswa')

@section('content')
<div class="main-content">
    <h4 class="fw-bold text-primary mb-4">👤 Profil Siswa</h4>

    <div class="card border-primary shadow-sm" style="max-width: 500px;">
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
        </div>
    </div>
</div>
@endsection
