<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lelang;
use App\Models\Masyarakat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin.
     */
    public function index()
    {
        $totalBarang    = Barang::count();
        $lelangAktif    = Lelang::where('status', 'dibuka')->count();
        $lelangSelesai  = Lelang::where('status', 'ditutup')->count();
        $totalMasyarakat = Masyarakat::count();

        return view('admin.dashboard', compact(
            'totalBarang',
            'lelangAktif',
            'lelangSelesai',
            'totalMasyarakat'
        ));
    }
}
