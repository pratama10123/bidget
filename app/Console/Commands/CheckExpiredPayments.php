<?php

namespace App\Console\Commands;

use App\Models\EmailLog;
use App\Models\Transaksi;
use App\Mail\AccountBlockedNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CheckExpiredPayments extends Command
{
    protected $signature = 'payment:check-expired';
    protected $description = 'Cek transaksi expired dan blokir user';

    public function handle(): void
    {
        $transaksis = Transaksi::where('status', 'pending')
            ->where('payment_deadline', '<', now())
            ->get();
        $count = 0;

        foreach ($transaksis as $transaksi) {
            $transaksi->update(['status' => 'failed']);

            $user = $transaksi->user;
            $user->block();

            Mail::to($user->email)->queue(new AccountBlockedNotification([
                'namaBarang'  => $transaksi->lelang->barang->nama_barang ?? 'Barang',
                'totalHarga'  => $transaksi->total_harga,
                'idTransaksi' => $transaksi->id_transaksi,
                'namaLengkap' => $user->nama_lengkap,
            ]));

            EmailLog::create([
                'id_transaksi'    => $transaksi->id_transaksi,
                'recipient_email' => $user->email,
                'recipient_name'  => $user->nama_lengkap,
                'email_type'      => 'blocked',
                'subject'         => "Akun Anda Telah Diblokir - Lelang {$transaksi->lelang->barang->nama_barang}",
                'status'          => 'queued',
            ]);

            $count++;
        }

        $this->info("{$count} transaksi expired telah diproses. User telah diblokir.");
    }
}
