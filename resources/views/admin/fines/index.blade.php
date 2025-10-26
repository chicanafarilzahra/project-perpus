@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h4 class="mb-4 text-primary fw-bold">
                <i class="fa-solid fa-money-bill me-2"></i> Riwayat Denda
            </h4>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary text-center">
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
                        @forelse ($fines as $index => $fine)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $fine->user->name ?? '-' }}</td>
                                <td>{{ $fine->book->judul ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($fine->tanggal_pinjam)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($fine->tanggal_kembali)->format('d-m-Y') }}</td>
                                <td class="text-end">Rp{{ number_format($fine->denda, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">
                                    <i>Tidak ada data denda</i>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <div class="alert alert-info border-0 shadow-sm">
                    <p><strong>Total Denda Siswa:</strong> Rp{{ number_format($totalDendaSiswa, 0, ',', '.') }}</p>                    <hr>
                    <p class="fw-bold text-primary">Total Semua Denda: Rp{{ number_format($totalSemuaDenda, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
