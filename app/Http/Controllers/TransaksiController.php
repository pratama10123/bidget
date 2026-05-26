<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TransaksiController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:web', 'not.blocked']);
    }

    /**
     * Tampilkan daftar transaksi milik user yang login.
     */
    public function index()
    {
        $transaksis = Transaksi::where('id_user', auth('web')->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('masyarakat.transaksi.index', compact('transaksis'));
    }

    /**
     * Tampilkan detail transaksi milik user yang login.
     */
    public function show($id)
    {
        $transaksi = Transaksi::where('id_user', auth('web')->id())
            ->with(['lelang.barang', 'verificator'])
            ->findOrFail($id);

        return view('masyarakat.transaksi.show', compact('transaksi'));
    }

    /**
     * Upload bukti pembayaran untuk transaksi tertentu.
     */
    public function uploadProof(Request $request, $id)
    {
        $transaksi = Transaksi::where('id_user', auth('web')->id())
            ->findOrFail($id);

        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,png', 'max:2048'],
        ]);

        if ($transaksi->payment_proof) {
            Storage::delete($transaksi->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment_proofs');

        $transaksi->update([
            'payment_proof' => $path,
        ]);

        return redirect()->route('transaksi.show', $transaksi->id_transaksi)
            ->with('success', 'Bukti pembayaran berhasil diunggah.');
    }
}
