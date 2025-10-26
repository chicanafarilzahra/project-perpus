@extends('layouts.guru')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4 text-primary">Daftar Buku yang Dipinjam</h4>

    <div class="row">
        @foreach ($loans as $loan)
        @php
            $tanggalKembali = \Carbon\Carbon::parse($loan->tanggal_pinjam)->addDays(7);
        @endphp

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0">
                {{-- Cover Buku --}}
                @if($loan->book->cover)
                    <img src="{{ asset('storage/covers/' . $loan->book->cover) }}"
                         class="card-img-top"
                         alt="Cover Buku"
                         style="height: 220px; object-fit: cover; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                @else
                    <img src="{{ asset('images/default_cover.jpg') }}"
                         class="card-img-top"
                         alt="Default Cover"
                         style="height: 220px; object-fit: cover;">
                @endif

                <div class="card-body" style="background-color: #f9fbff;">
                    <h6 class="card-title text-dark fw-bold">{{ $loan->book->judul }}</h6>
                    <p class="card-text mb-1"><i class="bi bi-person"></i> {{ $loan->book->penulis ?? '-' }}</p>
                    <p class="card-text mb-1"><i class="bi bi-building"></i> {{ $loan->book->penerbit ?? '-' }}</p>
                    <p class="card-text mb-2"><i class="bi bi-calendar3"></i> Tahun: {{ $loan->book->tahun ?? '-' }}</p>

                    <div class="p-2 rounded text-center" style="background-color: #e3f2fd; border: 1px solid #90caf9;">
                        <small class="text-primary">Nama Peminjam: {{ $loan->user->name }}</small><br>
                        <small class="text-primary">Tanggal Pinjam: {{ $loan->tanggal_pinjam }}</small><br>
                        <small class="text-primary">Tanggal Kembali Maksimal: {{ $tanggalKembali->format('Y-m-d') }}</small><br>
                        <small>Status: <span class="fw-bold text-success">{{ ucfirst($loan->status) }}</span></small>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
