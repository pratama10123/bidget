<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'tb_barang';

    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'id_barang',
        'nama_barang',
        'tgl',
        'harga_awal',
        'deskripsi_barang',
        'gambar',
    ];

    public function gambarUrl(): string
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }

        return asset('images/placeholder.jpg');
    }

    public function lelang()
    {
        return $this->hasMany(Lelang::class, 'id_barang', 'id_barang');
    }

    public function historyLelang()
    {
        return $this->hasMany(HistoryLelang::class, 'id_barang', 'id_barang');
    }
}
