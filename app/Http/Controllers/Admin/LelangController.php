<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Lelang;
use App\Models\EmailLog;
use App\Mail\WinnerNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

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

        DB::beginTransaction();

        try {
            $lelang->update([
                'status' => 'ditutup',
            ]);

            $pemenang = $lelang->getPemenang();
            $hargaAkhir = $lelang->getHargaAkhir();

            if (!$pemenang || !$hargaAkhir) {
                throw new \Exception('Tidak ada pemenang untuk lelang ini.');
            }

            // Generate order_id unik
            $orderId = 'LELANG-' . $lelang->id_lelang . '-' . time();

            // Set konfigurasi Midtrans
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');
            \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
            \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

            // Parameter Snap
            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $hargaAkhir,
                ],
                'customer_details' => [
                    'first_name' => $pemenang->nama_lengkap,
                    'email' => $pemenang->email,
                ],
                'callbacks' => [
                    'finish' => route('payment.success'),
                ],
            ];

            // Dapatkan Snap token dan redirect URL dari Midtrans
            $snapResponse = \Midtrans\Snap::createTransaction($params);
            $snapToken = $snapResponse->token;
            $redirectUrl = $snapResponse->redirect_url;

            // Buat transaksi
            $transaksi = \App\Models\Transaksi::create([
                'id_lelang'        => $lelang->id_lelang,
                'id_user'          => $pemenang->id_user,
                'total_harga'      => $hargaAkhir,
                'status'           => 'pending',
                'order_id'         => $orderId,
                'snap_token'       => $snapToken,
                'payment_method'   => 'midtrans',
                'payment_deadline' => now()->addDay(),
            ]);

            // Kirim email ke pemenang dengan link redirect Midtrans langsung
            Mail::to($pemenang->email)->send(new WinnerNotification($transaksi, [
                'namaPemenang'     => $pemenang->nama_lengkap,
                'namaBarang'       => $lelang->barang->nama_barang ?? 'Barang',
                'hargaAkhir'       => $hargaAkhir,
                'paymentLink'      => $redirectUrl,
                'deadlineFormatted' => $transaksi->payment_deadline->format('d M Y H:i'),
                'sisaJam'          => $transaksi->getRemainingHours(),
                'idTransaksi'      => $transaksi->id_transaksi,
            ]));

            // Catat email log
            \App\Models\EmailLog::create([
                'id_transaksi'    => $transaksi->id_transaksi,
                'recipient_email' => $pemenang->email,
                'recipient_name'  => $pemenang->nama_lengkap,
                'email_type'      => 'winner',
                'subject'         => "Selamat! Anda Memenangkan Lelang {$lelang->barang->nama_barang}",
                'status'          => 'sent',
            ]);

            DB::commit();

            return redirect()->route('admin.lelang.index')
                ->with('success', 'Lelang berhasil ditutup. Notifikasi pembayaran Midtrans telah dikirim ke pemenang.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('admin.lelang.index')
                ->with('error', 'Gagal menutup lelang: ' . $e->getMessage());
        }
    }
}
