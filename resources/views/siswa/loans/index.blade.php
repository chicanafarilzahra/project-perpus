@extends('layouts.siswa')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4 text-primary">📚 Daftar Buku yang Dipinjam</h4>

    <div class="row">
        @forelse ($loans as $loan)
        @php
            $tanggalPinjam = \Carbon\Carbon::parse($loan->tanggal_pinjam);
            $tanggalKembali = $tanggalPinjam->copy()->addDays(7);
            $denda = $loan->denda ?? 0;
        @endphp

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                {{-- Cover Buku --}}
                @if($loan->book->cover)
                    <img src="{{ asset('storage/covers/' . $loan->book->cover) }}" 
                         class="card-img-top rounded-top-4" 
                         alt="Cover Buku" 
                         style="height: 220px; object-fit: cover;">
                @else
                    <img src="{{ asset('images/default_cover.jpg') }}" 
                         class="card-img-top rounded-top-4" 
                         alt="Default Cover" 
                         style="height: 220px; object-fit: cover;">
                @endif

                <div class="card-body" style="background-color: #f9fbff;">
                    <h6 class="card-title text-dark fw-bold">{{ $loan->book->judul }}</h6>
                    <p class="card-text mb-1"><i class="bi bi-person"></i> {{ $loan->book->penulis ?? '-' }}</p>
                    <p class="card-text mb-1"><i class="bi bi-building"></i> {{ $loan->book->penerbit ?? '-' }}</p>
                    <p class="card-text mb-2"><i class="bi bi-calendar3"></i> Tahun: {{ $loan->book->tahun ?? '-' }}</p>

                    {{-- Info Peminjaman --}}
                    <div class="p-2 rounded text-center border" 
                         style="background-color: #e3f2fd; border-color: #90caf9;">
                        <small class="text-primary d-block">
                            📅 Tanggal Pinjam: {{ $tanggalPinjam->format('Y-m-d') }}
                        </small>
                        <small class="text-primary d-block">
                            ⏰ Batas Kembali: {{ $tanggalKembali->format('Y-m-d') }}
                        </small>

                        {{-- Status --}}
                        <small class="d-block mt-1">
                            Status: 
                            @switch($loan->status)
                                @case('menunggu_persetujuan')
                                    <span class="badge bg-warning text-dark">Menunggu Persetujuan Admin</span>
                                    @break
                                @case('disetujui')
                                    <span class="badge bg-primary">Disetujui</span>
                                    @break
                                @case('ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                    @break
                                @case('menunggu_validasi_pengembalian')
                                    <span class="badge bg-info text-dark">Menunggu Validasi Pengembalian</span>
                                    @break
                                @case('selesai')
                                    <span class="badge bg-success">Selesai</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span>
                            @endswitch
                        </small>

                        {{-- Denda --}}
                        @if($denda > 0)
                            <small class="text-danger fw-bold d-block mt-2">
                                💰 Denda: Rp{{ number_format($denda, 0, ',', '.') }}
                            </small>
                        @endif
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="text-center mt-3">
                        @if($loan->status === 'disetujui')
                            {{-- Ajukan Pengembalian --}}
                            <form action="{{ route('siswa.loans.requestReturn', $loan->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-arrow-repeat"></i> Ajukan Pengembalian
                                </button>
                            </form>
                        @elseif($loan->status === 'menunggu_persetujuan')
                            <small class="text-muted">⏳ Menunggu persetujuan admin</small>
                        @elseif($loan->status === 'menunggu_validasi_pengembalian')
                            <small class="text-muted">📦 Menunggu validasi pengembalian</small>
                        @elseif(in_array($loan->status, ['selesai', 'ditolak']))
                            {{-- Hapus catatan --}}
                            <form action="{{ route('siswa.loans.destroy', $loan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center mt-5">
            <p class="text-muted">Belum ada buku yang dipinjam.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
