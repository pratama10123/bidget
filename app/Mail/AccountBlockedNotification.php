<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountBlockedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public string $namaBarang;
    public string $totalHarga;
    public int $idTransaksi;
    public string $namaLengkap;

    public function __construct(array $data)
    {
        $this->namaBarang = $data['namaBarang'];
        $this->totalHarga = $data['totalHarga'];
        $this->idTransaksi = $data['idTransaksi'];
        $this->namaLengkap = $data['namaLengkap'];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "⚠️ PENTING: Akun Lelang Anda Telah Diblokir",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.account-blocked',
        );
    }
}
