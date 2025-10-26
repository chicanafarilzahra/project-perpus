@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4 class="text-primary mb-3">Riwayat Denda</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Denda (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dendas as $loan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $loan->user->name }}</td>
                    <td>{{ $loan->book->judul }}</td>
                    <td>{{ $loan->tanggal_pinjam }}</td>
                    <td>{{ $loan->tanggal_kembali ?? '-' }}</td>
                    <td>{{ number_format(max($loan->denda, $loan->calculateFine()), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada denda saat ini</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        <p><strong>Total Denda Siswa:</strong> Rp{{ number_format($totalDendaSiswa, 0, ',', '.') }}</p>
        <p><strong>Total Denda Guru:</strong> Rp{{ number_format($totalDendaGuru, 0, ',', '.') }}</p>
        <p><strong>Total Semua Denda:</strong> Rp{{ number_format($totalDenda, 0, ',', '.') }}</p>
    </div>
</div>
@endsection
