<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Lelang;
use Illuminate\Http\Request;

class LelangController extends Controller
{
    /**
     * Tampilkan daftar lelang, bisa difilter berdasarkan status.
     */
    public function index(Request $request)
    {
        $query = Lelang::with(['barang', 'petugas', 'pemenang']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $lelang = $query->latest()->paginate(10);

        return view('admin.lelang.index', compact('lelang'));
    }

    /**
     * Tampilkan form buka lelang baru.
     */
    public function create()
    {
        // Barang yang belum pernah dilelang, atau lelang terakhirnya bukan 'dibuka'
        $barang = Barang::whereDoesntHave('lelang', function ($q) {
            $q->where('status', 'dibuka');
        })->get();

        return view('admin.lelang.create', compact('barang'));
    }

    /**
     * Proses buka lelang baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_barang' => ['required', 'exists:tb_barang,id_barang'],
        ]);

        $barang = Barang::findOrFail($validated['id_barang']);

        // Cek kembali apakah barang masih available (race condition guard)
        $hasActiveLelang = $barang->lelang()->where('status', 'dibuka')->exists();
        if ($hasActiveLelang) {
            return redirect()->route('admin.lelang.create')
                ->with('error', 'Barang sedang memiliki lelang aktif.');
        }

        Lelang::create([
            'id_barang'   => $barang->id_barang,
            'tgl_lelang'  => now()->toDateString(),
            'harga_akhir' => $barang->harga_awal,
            'id_petugas'  => auth('petugas')->id(),
            'status'      => 'dibuka',
        ]);

        return redirect()->route('admin.lelang.index')
            ->with('success', 'Lelang berhasil dibuka.');
    }

    /**
     * Tutup lelang yang sedang aktif.
     */
    public function tutup($id)
    {
        $lelang = Lelang::findOrFail($id);

        if ($lelang->status !== 'dibuka') {
            return redirect()->route('admin.lelang.index')
                ->with('error', 'Lelang sudah ditutup.');
        }

        $lelang->update([
            'status' => 'ditutup',
        ]);

        return redirect()->route('admin.lelang.index')
            ->with('success', 'Lelang berhasil ditutup.');
    }
}
