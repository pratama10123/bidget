<x-mail::message>
# ⏰ Peringatan Pembayaran

Halo,

Pembayaran Anda untuk lelang **{{ $namaBarang }}** akan segera berakhir. Segera lakukan pembayaran sebelum batas waktu habis.

## Detail Transaksi

| Detail | Keterangan |
|:-------|:-----------|
| **ID Transaksi** | #{{ $idTransaksi }} |
| **Nama Barang** | {{ $namaBarang }} |
| **Batas Pembayaran** | {{ $deadlineFormatted }} |
| **Sisa Waktu** | {{ $sisaJam }} jam |

<x-mail::button :url="$paymentLink" color="warning">
Segera Bayar
</x-mail::button>

Jika tombol di atas tidak berfungsi, salin tautan berikut ke browser Anda:

`{{ $paymentLink }}`

Harap segera lakukan pembayaran untuk menghindari pembatalan otomatis.

Salam,<br>
**Tim Lelang**
</x-mail::message>
