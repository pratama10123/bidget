<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReminder extends Mailable
{
    use Queueable, SerializesModels;

    public string $namaBarang;
    public int $sisaJam;
    public string $paymentLink;
    public int $idTransaksi;
    public string $deadlineFormatted;

    public function __construct(array $data)
    {
        $this->namaBarang = $data['namaBarang'];
        $this->sisaJam = $data['sisaJam'];
        $this->paymentLink = $data['paymentLink'];
        $this->idTransaksi = $data['idTransaksi'];
        $this->deadlineFormatted = $data['deadlineFormatted'];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "⏰ Peringatan: Pembayaran Lelang {$this->namaBarang} Segera Berakhir",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.payment-reminder',
        );
    }
}
