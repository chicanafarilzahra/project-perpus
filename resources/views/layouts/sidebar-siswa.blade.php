<div class="d-flex flex-column flex-shrink-0 p-3 bg-white border-end shadow-sm"
     style="width: 240px; height: 100vh; position: fixed; top: 0; left: 0; z-index: 1000;">
    
    {{-- Judul Sidebar: otomatis pakai nama user --}}
    <h5 class="text-primary fw-bold mb-4 d-flex align-items-center">
        <i class="bi bi-person-circle me-2 fs-4"></i> 
        {{ Auth::user()->name ?? 'Siswa' }}
    </h5>

    {{-- Menu Navigasi --}}
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item mb-2">
            <a href="{{ route('siswa.dashboard') }}"
               class="nav-link d-flex align-items-center {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door me-2"></i> <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('siswa.books.index') }}"
               class="nav-link d-flex align-items-center {{ request()->routeIs('siswa.books.*') ? 'active' : '' }}">
                <i class="bi bi-book me-2"></i> <span>Buku</span>
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('siswa.loans.index') }}"
               class="nav-link d-flex align-items-center {{ request()->routeIs('siswa.loans.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right me-2"></i> <span>Peminjaman</span>
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="#" class="nav-link d-flex align-items-center">
                <i class="bi bi-coin me-2"></i> <span>Denda</span>
            </a>
        </li>
    </ul>
</div>

{{-- Styling --}}
<style>
    body { 
        margin: 0; 
        padding-left: 240px; 
        background-color: #f8f9fa; 
    }
    .nav-link {
        border-radius: 8px;
        padding: 10px 15px;
        font-weight: 500;
        color: #212529;
        transition: all 0.2s ease;
    }
    .nav-link:hover {
        background-color: #f1f3f5;
        color: #0d6efd;
    }
    .nav-link.active {
        background-color: #0d6efd !important;
        color: white !important;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
