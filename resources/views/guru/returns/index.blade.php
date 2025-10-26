@extends('layouts.app')

@section('content')
<div class="container">
    <h2>✅ Buku Dikembalikan (Guru)</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
            </tr>
        </thead>
        <tbody>
            @forelse($returns as $return)
                <tr>
                    <td>{{ $return->book->title }}</td>
                    <td>{{ $return->created_at->format('d M Y') }}</td>
                    <td>{{ $return->returned_at ? $return->returned_at->format('d M Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Belum ada buku dikembalikan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
