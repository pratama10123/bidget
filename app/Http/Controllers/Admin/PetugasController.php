<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\Lelang;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    /**
     * Tampilkan daftar semua petugas.
     */
    public function index()
    {
        $petugas = Petugas::with('level')->latest()->paginate(10);

        return view('admin.petugas.index', compact('petugas'));
    }

    /**
     * Tampilkan form tambah petugas.
     */
    public function create()
    {
        $levels = Level::all();

        return view('admin.petugas.create', compact('levels'));
    }

    /**
     * Simpan petugas baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_petugas' => ['required', 'string', 'max:25'],
            'username'     => ['required', 'string', 'max:25', 'unique:tb_petugas,username'],
            'password'     => ['required', 'string', 'min:6'],
            'id_level'     => ['required', 'exists:tb_level,id_level'],
        ]);

        Petugas::create([
            'nama_petugas' => $validated['nama_petugas'],
            'username'     => $validated['username'],
            'password'     => $validated['password'],
            'id_level'     => $validated['id_level'],
        ]);

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Petugas berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit petugas.
     */
    public function edit(string $id)
    {
        $petugas = Petugas::findOrFail($id);
        $levels  = Level::all();

        return view('admin.petugas.edit', compact('petugas', 'levels'));
    }

    /**
     * Update data petugas.
     */
    public function update(Request $request, string $id)
    {
        $petugas = Petugas::findOrFail($id);

        $rules = [
            'nama_petugas' => ['required', 'string', 'max:25'],
            'username'     => ['required', 'string', 'max:25', 'unique:tb_petugas,username,' . $petugas->id_petugas . ',id_petugas'],
            'password'     => ['nullable', 'string', 'min:6'],
            'id_level'     => ['required', 'exists:tb_level,id_level'],
        ];

        $validated = $request->validate($rules);

        $data = [
            'nama_petugas' => $validated['nama_petugas'],
            'username'     => $validated['username'],
            'id_level'     => $validated['id_level'],
        ];

        // Hanya update password jika diisi
        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $petugas->update($data);

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Petugas berhasil diperbarui.');
    }

    /**
     * Hapus petugas.
     */
    public function destroy(string $id)
    {
        $petugas = Petugas::findOrFail($id);

        // Cek apakah petugas sedang menjadi pembuka lelang yang statusnya dibuka
        $hasActiveLelang = Lelang::where('id_petugas', $petugas->id_petugas)
            ->where('status', 'dibuka')
            ->exists();

        if ($hasActiveLelang) {
            return redirect()->route('admin.petugas.index')
                ->with('error', 'Petugas tidak dapat dihapus karena sedang membuka lelang aktif.');
        }

        $petugas->delete();

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Petugas berhasil dihapus.');
    }
}
