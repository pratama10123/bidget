<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::latest()->paginate(10);

        return view('admin.barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang'      => ['required', 'string', 'max:25'],
            'tgl'              => ['required', 'date'],
            'harga_awal'       => ['required', 'numeric'],
            'deskripsi_barang' => ['nullable', 'string'],
            'gambar'           => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        Barang::create($validated);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);

        return view('admin.barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'nama_barang'      => ['required', 'string', 'max:25'],
            'tgl'              => ['required', 'date'],
            'harga_awal'       => ['required', 'numeric'],
            'deskripsi_barang' => ['nullable', 'string'],
            'gambar'           => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus file lama jika ada
            if ($barang->gambar) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($barang->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        $barang->update($validated);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);

        // Cek apakah barang memiliki lelang aktif (dibuka)
        $hasActiveLelang = $barang->lelang()
            ->where('status', 'dibuka')
            ->exists();

        if ($hasActiveLelang) {
            return redirect()->route('admin.barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena masih memiliki lelang aktif.');
        }

        // Hapus file gambar jika ada
        if ($barang->gambar) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($barang->gambar);
        }

        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
