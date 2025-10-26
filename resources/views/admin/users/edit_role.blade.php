@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Ubah Role: {{ $user->name }}</h4>
    <form method="POST" action="{{ route('admin.users.updateRole', $user->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Pilih Role</label>
            <select name="role" class="form-select">
                <option value="siswa" {{ $user->role == 'siswa' ? 'selected' : '' }}>Siswa</option>
                <option value="guru" {{ $user->role == 'guru' ? 'selected' : '' }}>Guru</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
