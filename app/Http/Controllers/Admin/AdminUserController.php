<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:petugas', 'role:administrator']);
    }

    /**
     * Tampilkan daftar user yang diblokir.
     */
    public function blockedUsers()
    {
        $users = Masyarakat::blocked()
            ->with(['transactions' => function ($query) {
                $query->where('status', 'expired')
                    ->latest('updated_at');
            }])
            ->paginate(20);

        return view('admin.user.blocked', compact('users'));
    }

    /**
     * Unblock user.
     */
    public function unblock($id)
    {
        $user = Masyarakat::findOrFail($id);

        $user->unblock();

        return redirect()->route('admin.user.blocked')
            ->with('success', 'User berhasil di-unblock.');
    }
}
