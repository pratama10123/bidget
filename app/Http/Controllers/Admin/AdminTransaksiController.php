<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Mail\AccountUnblockedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminTransaksiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:petugas');
    }

    /**
     * Tampilkan daftar transaksi dengan filter status.
     */
    public function index(Request $request)
    {
        $query = Transaksi::with(['user', 'lelang.barang', 'verificator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksis = $query->latest()->paginate(20);

        return view('admin.transaksi.index', compact('transaksis'));
    }

    /**
     * Tampilkan detail transaksi.
     */
    public function show($id)
    {
        $transaksi = Transaksi::with(['user', 'lelang.barang', 'verificator'])
            ->findOrFail($id);

        return view('admin.transaksi.show', compact('transaksi'));
    }

    /**
     * Unblock user dari transaksi tertentu.
     */
    public function unblockUser($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $user = $transaksi->user;

        $user->unblock();

        Mail::to($user->email)->queue(new AccountUnblockedNotification([
            'namaLengkap' => $user->nama_lengkap,
        ]));

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'User berhasil di-unblock dan notifikasi telah dikirim.');
    }
}
