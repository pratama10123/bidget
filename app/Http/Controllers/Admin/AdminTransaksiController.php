<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Mail\PaymentSuccessConfirmation;
use App\Mail\AccountUnblockedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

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
     * Verifikasi pembayaran transaksi.
     */
    public function verify($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update([
            'status'       => 'paid',
            'paid_at'      => now(),
            'verified_by'  => auth('petugas')->id(),
            'verified_at'  => now(),
        ]);

        Mail::to($transaksi->user->email)->queue(new PaymentSuccessConfirmation([
            'namaBarang'  => $transaksi->lelang->barang->nama_barang ?? 'Barang',
            'totalHarga'  => $transaksi->total_harga,
            'idTransaksi' => $transaksi->id_transaksi,
            'paidAt'      => $transaksi->paid_at->format('d M Y H:i'),
        ]));

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    /**
     * Tolak bukti pembayaran (hapus file bukti).
     */
    public function reject($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->payment_proof) {
            Storage::delete($transaksi->payment_proof);
        }

        $transaksi->update([
            'payment_proof' => null,
        ]);

        return redirect()->route('admin.transaksi.show', $transaksi->id_transaksi)
            ->with('success', 'Bukti pembayaran berhasil ditolak dan dihapus.');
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
