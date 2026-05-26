<?php

namespace App\Mail;

use App\Models\Transaksi;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WinnerNotification extends Mailable
{
    use Queueable, SerializesModels;

    public Transaksi $transaksi;
    public string $namaPemenang;
    public string $namaBarang;
    public string $hargaAkhir;
    public string $paymentLink;
    public string $deadlineFormatted;
    public int $sisaJam;
    public int $idTransaksi;

    public function __construct(Transaksi $transaksi, array $data)
    {
        $this->transaksi = $transaksi;
        $this->namaPemenang = $data['namaPemenang'];
        $this->namaBarang = $data['namaBarang'];
        $this->hargaAkhir = $data['hargaAkhir'];
        $this->paymentLink = $data['paymentLink'];
        $this->deadlineFormatted = $data['deadlineFormatted'];
        $this->sisaJam = $data['sisaJam'];
        $this->idTransaksi = $data['idTransaksi'];
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "🎉 Selamat! Anda Memenangkan Lelang {$this->namaBarang}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.winner-notification',
        );
    }
}
