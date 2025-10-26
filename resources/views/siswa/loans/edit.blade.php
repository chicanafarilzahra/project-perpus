@extends('layouts.siswa')

@section('content')
<div class="container mt-4">
    <h4 class="fw-bold mb-4">
        <i class="fa fa-edit text-primary me-2"></i>Edit Data Peminjaman
    </h4>

    <div class="card shadow border-0">
        <div class="card-body">
            <form action="{{ route('siswa.loans.update', $loan->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Judul Buku --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Buku</label>
                    <select name="book_id" class="form-select" required>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}" {{ $loan->book_id == $book->id ? 'selected' : '' }}>
                                {{ $book->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal --}}
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Tanggal Pinjam</label>
                        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                               value="{{ $loan->tanggal_pinjam ? date('Y-m-d', strtotime($loan->tanggal_pinjam)) : '' }}"
                               class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Batas Pengembalian (7 Hari Setelah Pinjam)</label>
                        <input type="date" id="batas_pengembalian" name="batas_pengembalian"
                               value="{{ $loan->batas_pengembalian ? date('Y-m-d', strtotime($loan->batas_pengembalian)) : '' }}"
                               class="form-control" readonly>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali"
                               value="{{ $loan->tanggal_kembali ? date('Y-m-d', strtotime($loan->tanggal_kembali)) : '' }}"
                               class="form-control">
                    </div>
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="dipinjam" {{ $loan->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ $loan->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('siswa.loans.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script otomatis batas pengembalian --}}
<script>
    document.getElementById('tanggal_pinjam').addEventListener('change', function () {
        let tglPinjam = new Date(this.value);
        if (!isNaN(tglPinjam)) {
            let batas = new Date(tglPinjam);
            batas.setDate(batas.getDate() + 7); // tambah 7 hari
            let batasStr = batas.toISOString().split('T')[0];
            document.getElementById('batas_pengembalian').value = batasStr;
        }
    });
</script>
@endsection
