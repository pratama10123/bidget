<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lelang extends Model
{
    protected $table = 'tb_lelang';
    protected $primaryKey = 'id_lelang';
    public $timestamps = true;

    protected $fillable = [
        'id_barang',
        'tgl_lelang',
        'harga_akhir',
        'id_user',
        'id_petugas',
        'status',
    ];

    // Relasi ke Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    // Relasi ke Masyarakat (pemenang)
    public function pemenang()
    {
        return $this->belongsTo(Masyarakat::class, 'id_user', 'id_user');
    }

    // Relasi ke Petugas
    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }

    // Relasi ke HistoryLelang
    public function history()
    {
        return $this->hasMany(HistoryLelang::class, 'id_lelang');
    }

    // Relasi ke Transaksi
    public function transaksi()
    {
        return $this->hasOne(Transaksi::class, 'id_lelang', 'id_lelang');
    }

    public function getPemenang(): ?Masyarakat
    {
        $highestBid = $this->history()
            ->with('user')
            ->orderBy('penawaran_harga', 'desc')
            ->first();

        return $highestBid?->user;
    }

    public function getHargaAkhir()
    {
        $highestBid = $this->history()
            ->orderBy('penawaran_harga', 'desc')
            ->first();

        return $highestBid?->penawaran_harga;
    }

    public function hasTransaction(): bool
    {
        return $this->transaksi()->exists();
    }
}
