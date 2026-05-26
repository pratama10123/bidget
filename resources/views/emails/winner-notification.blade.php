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

Silakan lakukan pembayaran melalui link berikut:

<x-mail::button :url="$paymentLink" color="success">
Bayar via Midtrans
</x-mail::button>

Jika tombol di atas tidak berfungsi, salin tautan berikut ke browser Anda:

`{{ $paymentLink }}`

Pembayaran akan diproses secara otomatis setelah Anda menyelesaikan pembayaran di halaman Midtrans.

Terima kasih telah berpartisipasi dalam lelang kami!

Salam,<br>
**Tim Lelang**
</x-mail::message>
