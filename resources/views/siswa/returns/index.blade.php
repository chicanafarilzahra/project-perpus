@extends('layouts.app')

@section('content')
<div class="container">
    <h2>✅ Buku yang Sudah Dikembalikan</h2>

    <div class="card mt-3 shadow">
        <div class="card-body">
            @if($returns->isEmpty())
                <p class="text-muted">Belum ada buku yang dikembalikan.</p>
            @else
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Dikembalikan</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($returns as $loan)
                        <tr>
                            <td>{{ $loan->book->judul }}</td>
                            <td>{{ $loan->tanggal_pinjam->format('d-m-Y') }}</td>
                            <td>{{ $loan->updated_at->format('d-m-Y') }}</td>
                            <td>Rp {{ number_format($loan->denda, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('siswa.returns.destroy', $loan->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus riwayat pengembalian ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
