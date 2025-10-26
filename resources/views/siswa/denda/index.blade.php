@extends('layouts.siswa')

@section('content')
<div class="container">
    <h2 class="mb-3">💰 Daftar Denda</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loansWithFines as $loan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $loan->book->judul ?? '-' }}</td> {{-- tampilkan judul buku --}}
                    <td>{{ $loan->tanggal_pinjam }}</td>
                    <td>{{ $loan->tanggal_kembali ?? '-' }}</td>
                    <td>
                        Rp {{ number_format($loan->current_fine, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data denda 📭</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
