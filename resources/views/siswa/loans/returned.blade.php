@extends('layouts.siswa')

@section('content')
<div class="container">
    <h2>Riwayat Pengembalian</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Tanggal Kembali</th>
            </tr>
        </thead>
        <tbody>
            @foreach($returns as $return)
            <tr>
                <td>{{ $return->book->title }}</td>
                <td>{{ $return->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
