<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="mb-4">📚 Perpus</h4>

        <div class="mb-4 text-center">
            <img src="https://via.placeholder.com/100" class="rounded-circle mb-2" alt="Foto Profil">
            @if(Auth::check())
                <p>{{ Auth::user()->name }}</p>
            @endif
        </div>

        <ul class="nav flex-column">
            @if(Auth::user()->role === 'admin')
                <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link text-white">Dashboard</a></li>
                <li class="nav-item"><a href="{{ route('admin.books.index') }}" class="nav-link text-white">Kelola Buku</a></li>
                <li class="nav-item"><a href="{{ route('admin.users.index') }}" class="nav-link text-white">Kelola User</a></li>
                <li class="nav-item"><a href="{{ route('admin.loans.index') }}" class="nav-link text-white">Kelola Peminjaman</a></li>
            @elseif(Auth::user()->role === 'guru')
                <li class="nav-item"><a href="{{ route('guru.dashboard') }}" class="nav-link text-white">Dashboard</a></li>
                <li class="nav-item"><a href="{{ route('guru.books.index') }}" class="nav-link text-white">Katalog Buku</a></li>
                <li class="nav-item"><a href="{{ route('guru.loans.index') }}" class="nav-link text-white">Peminjaman</a></li>
                <li class="nav-item"><a href="{{ route('guru.loans.history') }}" class="nav-link text-white">History</a></li>
            @elseif(Auth::user()->role === 'siswa')
                <li class="nav-item"><a href="{{ route('siswa.dashboard') }}" class="nav-link text-white">Dashboard</a></li>
                <li class="nav-item"><a href="{{ route('siswa.books.index') }}" class="nav-link text-white">Katalog Buku</a></li>
                <li class="nav-item"><a href="{{ route('siswa.loans.index') }}" class="nav-link text-white">Peminjaman</a></li>
                <li class="nav-item"><a href="{{ route('siswa.loans.history') }}" class="nav-link text-white">History</a></li>
                <li class="nav-item"><a href="{{ route('siswa.denda.index') }}" class="nav-link text-white">Denda</a></li>
            @endif
        </ul>

        <div class="mt-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger w-100">Logout</button>
            </form>
        </div>
    </div>

    <!-- Content -->
    <div class="flex-grow-1 p-4">
        @yield('content')
    </div>
</div>
</body>
</html>
