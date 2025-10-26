@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary">
                <i class="bi bi-journal-bookmark"></i> Kelola Peminjaman
            </h3>
            <p class="text-secondary mb-0">Pantau semua data peminjaman buku di perpustakaan</p>
        </div>
        <a href="{{ route('admin.loans.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Peminjaman
        </a>
    </div>

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('admin.loans.index') }}" class="mb-3">
        <input type="text" name="search" class="form-control"
            placeholder="Cari nama peminjam..."
            value="{{ request('search') }}">
    </form>

    {{-- Tabel Data Peminjaman --}}
    <div class="table-responsive shadow-sm rounded-3">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $index => $loan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $loan->user->name ?? '-' }} 
                        <small class="text-muted">({{ ucfirst($loan->user->role ?? '-') }})</small>
                    </td>
                    <td>{{ $loan->book->judul ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</td>

                    {{-- Status --}}
                    <td>
                        @switch($loan->status)
                            @case('menunggu_persetujuan')
                                <span class="badge bg-warning text-dark px-3 py-2">Menunggu Persetujuan</span>
                                @break
                            @case('disetujui')
                                <span class="badge bg-primary px-3 py-2">Disetujui</span>
                                @break
                            @case('ditolak')
                                <span class="badge bg-danger px-3 py-2">Ditolak</span>
                                @break
                            @case('menunggu_validasi_pengembalian')
                                <span class="badge bg-info text-dark px-3 py-2">Menunggu Validasi Pengembalian</span>
                                @break
                            @case('selesai')
                                <span class="badge bg-success px-3 py-2">Selesai</span>
                                @break
                            @default
                                <span class="badge bg-secondary px-3 py-2">{{ ucfirst($loan->status) }}</span>
                        @endswitch
                    </td>

                    {{-- Denda --}}
                    <td class="text-danger fw-bold">
                        Rp {{ number_format($loan->denda, 0, ',', '.') }}
                    </td>

                    {{-- Aksi --}}
                    <td>
                        {{-- Validasi Peminjaman --}}
                        @if($loan->status == 'menunggu_persetujuan')
                            <form action="{{ route('admin.loans.approve', $loan->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm px-3">
                                    <i class="bi bi-check-circle"></i> Setujui
                                </button>
                            </form>
                            <form action="{{ route('admin.loans.reject', $loan->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger btn-sm px-3">
                                    <i class="bi bi-x-circle"></i> Tolak
                                </button>
                            </form>
                        @endif

                        {{-- Validasi Pengembalian --}}
                        @if($loan->status == 'menunggu_validasi_pengembalian')
                            <form action="{{ route('admin.loans.approveReturn', $loan->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-primary btn-sm px-3">
                                    <i class="bi bi-arrow-repeat"></i> Setujui Pengembalian
                                </button>
                            </form>
                        @endif

                        {{-- Hapus jika sudah selesai --}}
                        @if($loan->status == 'selesai' || $loan->status == 'ditolak')
                            <form action="{{ route('admin.loans.destroy', $loan->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm px-3"
                                    onclick="return confirm('Yakin ingin menghapus peminjaman ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-muted py-3">Belum ada data peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
