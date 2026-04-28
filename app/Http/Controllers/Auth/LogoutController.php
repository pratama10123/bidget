<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Logout dari guard yang sedang aktif.
     * Deteksi guard sebelum logout, lalu redirect sesuai asal guard.
     */
    public function logout(Request $request)
    {
        $isPetugas = Auth::guard('petugas')->check();
        $isMasyarakat = Auth::guard('web')->check();

        if ($isPetugas) {
            Auth::guard('petugas')->logout();
        } elseif ($isMasyarakat) {
            Auth::guard('web')->logout();
        } else {
            return redirect('/');
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isPetugas) {
            return redirect('/petugas/login');
        }

        return redirect('/');
    }
}
