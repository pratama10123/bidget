<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryLelang extends Model
{
    protected $table = 'history_lelang';

    protected $primaryKey = 'id_history';

    public $timestamps = false;

    protected $fillable = [
        'id_lelang',
        'id_barang',
        'id_user',
        'penawaran_harga',
    ];

    /**
     * Relasi ke tabel lelang
     */
    public function lelang()
    {
        return $this->belongsTo(Lelang::class, 'id_lelang', 'id_lelang');
    }

    /**
     * Relasi ke tabel barang
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    /**
     * Relasi ke tabel masyarakat (user)
     */
    public function user()
    {
        return $this->belongsTo(Masyarakat::class, 'id_user', 'id_user');
    }
}
