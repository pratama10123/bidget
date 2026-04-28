<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LelangPublicController extends Controller
{
    /**
     * Tampilkan halaman daftar lelang publik.
     */
    public function index()
    {
        return view('lelang.index');
    }

    /**
     * Tampilkan halaman detail lelang publik.
     */
    public function show($id)
    {
        return view('lelang.show', compact('id'));
    }
}
