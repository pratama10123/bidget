<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountUnblockedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public string $namaLengkap;

    public function __construct(array $data)
    {
        $this->namaLengkap = $data['namaLengkap'];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '✅ Akun Lelang Anda Telah Aktif Kembali',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.account-unblocked',
        );
    }
}
