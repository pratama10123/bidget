<x-mail::message>
# ✅ Pembayaran Dikonfirmasi

Halo,

Pembayaran Anda untuk lelang **{{ $namaBarang }}** telah berhasil dikonfirmasi.

## Detail Pembayaran

| Detail | Keterangan |
|:-------|:-----------|
| **ID Transaksi** | #{{ $idTransaksi }} |
| **Nama Barang** | {{ $namaBarang }} |
| **Total Pembayaran** | Rp {{ number_format((float) $totalHarga, 0, ',', '.') }} |
| **Waktu Pembayaran** | {{ $paidAt }} |

<x-mail::button :url="url('/transaksi/' . $idTransaksi)" color="success">
Lihat Detail Transaksi
</x-mail::button>

Terima kasih telah melakukan pembayaran tepat waktu. Barang akan segera diproses lebih lanjut.

Salam,<br>
**Tim Lelang**
</x-mail::message>
