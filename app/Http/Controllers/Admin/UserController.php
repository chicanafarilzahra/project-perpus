<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:siswa,guru,admin',
            'nis' => 'nullable|string|unique:users,nis',
            'nip' => 'nullable|string|unique:users,nip',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
            'nis' => $request->nis,
            'nip' => $request->nip,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function editRole(User $user)
    {
        return view('admin.users.edit_role', compact('user'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:siswa,guru,admin',
        ]);

        $user->update([
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Role berhasil diubah.');
    }
    public function destroy($id)
{
    $user = \App\Models\User::findOrFail($id);

    // Cegah penghapusan akun admin utama
    if ($user->role === 'admin' && $user->email === 'admin@perpus.com') {
        return back()->with('error', 'Akun admin utama tidak dapat dihapus.');
    }

    $user->delete();

    return back()->with('success', 'User berhasil dihapus.');
}

}
