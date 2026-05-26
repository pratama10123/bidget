<?php

namespace App\Console\Commands;

use App\Models\EmailLog;
use App\Models\Transaksi;
use App\Mail\PaymentReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendPaymentReminder extends Command
{
    protected $signature = 'payment:send-reminder';
    protected $description = 'Kirim pengingat pembayaran untuk transaksi yang mendekati deadline';

    public function handle(): void
    {
        $transaksis = Transaksi::needReminder()->get();
        $count = 0;

        foreach ($transaksis as $transaksi) {
            $alreadySent = EmailLog::where('id_transaksi', $transaksi->id_transaksi)
                ->where('email_type', 'reminder')
                ->where('created_at', '>=', now()->subHours(2))
                ->exists();

            if ($alreadySent) {
                continue;
            }

            $user = $transaksi->user;

            Mail::to($user->email)->queue(new PaymentReminder([
                'namaBarang'       => $transaksi->lelang->barang->nama_barang ?? 'Barang',
                'sisaJam'          => $transaksi->getRemainingHours(),
                'paymentLink'      => $transaksi->payment_link ?? route('transaksi.show', $transaksi->id_transaksi),
                'idTransaksi'      => $transaksi->id_transaksi,
                'deadlineFormatted' => $transaksi->payment_deadline->format('d M Y H:i'),
            ]));

            EmailLog::create([
                'id_transaksi'    => $transaksi->id_transaksi,
                'recipient_email' => $user->email,
                'recipient_name'  => $user->nama_lengkap,
                'email_type'      => 'reminder',
                'subject'         => "Peringatan Pembayaran - {$transaksi->lelang->barang->nama_barang}",
                'status'          => 'queued',
            ]);

            $count++;
        }

        $this->info("{$count} pengingat pembayaran telah dikirim.");
    }
}
