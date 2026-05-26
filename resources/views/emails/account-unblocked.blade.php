<x-mail::message>
# ✅ Akun Anda Aktif Kembali

Yth. {{ $namaLengkap }},

Akun lelang Anda telah **diaktifkan kembali** oleh administrator. Anda kini dapat login dan mengakses layanan lelang seperti biasa.

Silakan login untuk melanjutkan aktivitas Anda.

<x-mail::button :url="url('/login')" color="success">
🔑 Login Sekarang
</x-mail::button>

Terima kasih atas perhatiannya.

Salam,
**Tim Lelang**
</x-mail::message>
