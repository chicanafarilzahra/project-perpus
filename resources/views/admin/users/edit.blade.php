@extends('admin.layouts.admin')

@section('title', 'Edit User')

@section('content')
<h1>Edit User</h1>
<form action="{{ route('admin.users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nama:</label>
    <input type="text" name="name" value="{{ $user->name }}" required>
    <label>Email:</label>
    <input type="email" name="email" value="{{ $user->email }}" required>
    <label>Role:</label>
    <select name="role" required>
        <option value="siswa" {{ $user->role=='siswa'?'selected':'' }}>Siswa</option>
        <option value="guru" {{ $user->role=='guru'?'selected':'' }}>Guru</option>
        <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
    </select>
    <button type="submit">Update</button>
</form>
@endsection
