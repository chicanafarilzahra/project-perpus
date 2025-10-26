<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/siswa/dashboard'; // default redirect setelah register

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'nis' => ['nullable', 'string', 'unique:users,nis'],
            'nip' => ['nullable', 'string', 'unique:users,nip'],
        ]);
    }

    protected function create(array $data)
    {
        // Tentukan role otomatis:
        $role = 'siswa'; // default siswa
        if (!empty($data['nip'])) {
            $role = 'guru';
        }

        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'nis' => $data['nis'] ?? null,
            'nip' => $data['nip'] ?? null,
            'role' => $role,
        ]);
    }
}
