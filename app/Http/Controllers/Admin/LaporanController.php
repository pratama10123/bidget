<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lelang;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Tampilkan laporan lelang yang sudah ditutup beserta pemenang.
     */
    public function index()
    {
        $lelang = Lelang::where('status', 'ditutup')
            ->with(['barang', 'pemenang', 'petugas'])
            ->latest()
            ->paginate(10);

        return view('admin.laporan.index', compact('lelang'));
    }
}
