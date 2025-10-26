<div class="sidebar bg-dark text-white p-3">
    <h4 class="mb-1 d-flex align-items-center">
    <i class="fas fa-user-circle me-2"></i> {{ Auth::user()->name }}
</h4>
<small class="text-secondary">{{ ucfirst(Auth::user()->role) }}</small>
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('siswa.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('siswa.books.index') }}">
                <i class="fas fa-book"></i> Daftar Buku
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('siswa.peminjaman.index') }}">
                <i class="fas fa-book-reader"></i> Peminjaman
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('siswa.peminjaman.history') }}">
                <i class="fas fa-history"></i> Riwayat Peminjaman
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('siswa.returns.index') }}">
                <i class="fas fa-check-circle"></i> Buku Dikembalikan
            </a>
        </li>
    </ul>
</div>
