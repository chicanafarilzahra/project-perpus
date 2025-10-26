@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Edit Buku</h3>

    <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" id="judul" class="form-control" value="{{ $book->judul }}" required>
        </div>

        <div class="mb-3">
            <label for="penulis" class="form-label">Penulis</label>
            <input type="text" name="penulis" id="penulis" class="form-control" value="{{ $book->penulis }}" required>
        </div>

        <div class="mb-3">
            <label for="tahun" class="form-label">Tahun</label>
            <input type="number" name="tahun" id="tahun" class="form-control" value="{{ $book->tahun }}" required>
        </div>

        <div class="mb-3">
            <label for="isbn" class="form-label">ISBN</label>
            <input type="text" name="isbn" id="isbn" class="form-control" value="{{ $book->isbn }}" placeholder="Masukkan ISBN buku">
        </div>

        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" value="{{ $book->stok }}" required>
        </div>

        <div class="mb-3">
            <label for="cover" class="form-label">Cover Buku</label>
            <input type="file" name="cover" id="cover" class="form-control" accept="image/*" onchange="previewCover(event)">
            
            {{-- tampilkan cover lama kalau ada --}}
            @if($book->cover)
                <img src="{{ asset('storage/' . $book->cover) }}" 
                     id="cover-preview" class="mt-3" style="max-height:200px;">
            @else
                <img id="cover-preview" class="mt-3" style="max-height:200px; display:none;">
            @endif
        </div>

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
function previewCover(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('cover-preview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
