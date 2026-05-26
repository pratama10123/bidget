<x-mail::message>
# 🎉 Selamat, {{ $namaPemenang }}!

Anda telah memenangkan lelang untuk barang **{{ $namaBarang }}** dengan harga akhir **Rp {{ number_format((float) $hargaAkhir, 0, ',', '.') }}**.

## Detail Transaksi

| Detail | Keterangan |
|:-------|:-----------|
| **ID Transaksi** | #{{ $idTransaksi }} |
| **Nama Barang** | {{ $namaBarang }} |
| **Harga Akhir** | Rp {{ number_format((float) $hargaAkhir, 0, ',', '.') }} |
| **Batas Pembayaran** | {{ $deadlineFormatted }} |
| **Sisa Waktu** | {{ $sisaJam }} jam |

Segera lakukan pembayaran sebelum batas waktu yang ditentukan untuk mengkonfirmasi kemenangan Anda.

<x-mail::button :url="$paymentLink" color="success">
Bayar Sekarang
</x-mail::button>

Jika tombol di atas tidak berfungsi, salin tautan berikut ke browser Anda:

`{{ $paymentLink }}`

Terima kasih telah berpartisipasi dalam lelang kami!

Salam,<br>
**Tim Lelang**
</x-mail::message>
