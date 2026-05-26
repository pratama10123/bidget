<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi masyarakat.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi masyarakat.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:25'],
            'username'     => ['required', 'string', 'max:25', 'unique:tb_masyarakat,username'],
            'password'     => ['required', 'string', 'min:8'],
            'email'        => ['required', 'email', 'max:255', 'unique:tb_masyarakat,email'],
        ]);

        $user = Masyarakat::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'username'     => $validated['username'],
            'password'     => Hash::make($validated['password']),
            'email'        => $validated['email'],
        ]);

        Auth::guard('web')->login($user);

        $request->session()->regenerate();

        return redirect('/');
    }
}
