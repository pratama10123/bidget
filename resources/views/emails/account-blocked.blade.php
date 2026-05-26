<x-mail::message>
# ⚠️ Pemberitahuan Pemblokiran Akun

Yth. {{ $namaLengkap }},

Dengan ini kami informasikan bahwa **Akun Lelang Anda telah diblokir** karena pembayaran untuk lelang **{{ $namaBarang }}** telah melewati batas waktu.

## Detail Transaksi

| Detail | Keterangan |
|:-------|:-----------|
| **Nama Lengkap** | {{ $namaLengkap }} |
| **Nama Barang** | {{ $namaBarang }} |
| **Total Harga** | Rp {{ number_format((float) $totalHarga, 0, ',', '.') }} |
| **ID Transaksi** | #{{ $idTransaksi }} |

Untuk mengaktifkan kembali akun Anda, silakan hubungi administrator atau lakukan pembayaran melalui rekening berikut:

**Bank BCA** — 1234567890<br>
**Atas Nama:** Sistem Lelang<br>
**Kode Unik:** #{{ $idTransaksi }}

<x-mail::button :url="url('/kontak')" color="error">
Hubungi Kami
</x-mail::button>

Setelah melakukan pembayaran, silakan hubungi administrator untuk verifikasi.

Kami mohon maaf atas ketidaknyamanan ini.

Salam,<br>
**Tim Lelang**
</x-mail::message>
