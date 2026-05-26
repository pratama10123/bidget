<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function checkout($snapToken)
    {
        $transaksi = Transaksi::where('snap_token', $snapToken)->firstOrFail();

        if ($transaksi->status !== 'pending') {
            return redirect()->route('payment.failed')->with('error', 'Transaksi ini sudah tidak aktif.');
        }

        // Redirect langsung ke halaman Midtrans
        $midtransUrl = 'https://app.sandbox.midtrans.com/snap/v1/transactions/' . $snapToken . '/redirect';
        return redirect()->away($midtransUrl);
    }

    public function success(Request $request)
    {
        // Cari transaksi berdasarkan order_id dari parameter Midtrans
        $orderId = $request->query('order_id');

        if (!$orderId) {
            return redirect()->route('payment.failed')->with('error', 'Order ID tidak ditemukan.');
        }

        $transaksi = Transaksi::where('order_id', $orderId)->first();

        if (!$transaksi) {
            return redirect()->route('payment.failed')->with('error', 'Transaksi tidak ditemukan.');
        }

        // Update status jadi paid
        $transaksi->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return view('payment.success', compact('transaksi'));
    }

    public function failed(Request $request)
    {
        $orderId = $request->query('order_id');
        $transaksi = null;

        if ($orderId) {
            $transaksi = Transaksi::where('order_id', $orderId)->first();
        }

        return view('payment.failed', compact('transaksi'));
    }
}
