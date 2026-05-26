<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    protected $table = 'tb_email_logs';

    protected $primaryKey = 'id_log';

    public $timestamps = true;

    protected $fillable = [
        'id_transaksi',
        'recipient_email',
        'recipient_name',
        'email_type',
        'subject',
        'status',
        'error_message',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }
}
