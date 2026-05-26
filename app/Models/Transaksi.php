<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'tb_transaksi';

    protected $primaryKey = 'id_transaksi';

    public $timestamps = true;

    protected $fillable = [
        'id_lelang',
        'id_user',
        'total_harga',
        'status',
        'payment_link',
        'payment_method',
        'payment_deadline',
        'paid_at',
        'payment_proof',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'payment_deadline' => 'datetime',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
            'total_harga' => 'decimal:2',
        ];
    }

    public function lelang()
    {
        return $this->belongsTo(Lelang::class, 'id_lelang', 'id_lelang');
    }

    public function user()
    {
        return $this->belongsTo(Masyarakat::class, 'id_user', 'id_user');
    }

    public function verificator()
    {
        return $this->belongsTo(Petugas::class, 'verified_by', 'id_petugas');
    }

    public function isExpired(): bool
    {
        return $this->status === 'pending' && now() > $this->payment_deadline;
    }

    public function canBePaid(): bool
    {
        return $this->status === 'pending' && now() <= $this->payment_deadline;
    }

    public function getRemainingHours(): int
    {
        if ($this->status !== 'pending') {
            return 0;
        }

        return max(0, (int) now()->diffInHours($this->payment_deadline, false));
    }

    public function markAsPaid(?string $proof = null): void
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_proof' => $proof,
        ]);
    }

    public function markAsExpired(): void
    {
        $this->update([
            'status' => 'expired',
        ]);
    }

    public function scopePending(Builder $query): void
    {
        $query->where('status', 'pending');
    }

    public function scopeExpiredButStillPending(Builder $query): void
    {
        $query->where('status', 'pending')
            ->where('payment_deadline', '<', now());
    }

    public function scopeNeedReminder(Builder $query): void
    {
        $query->where('status', 'pending')
            ->where('payment_deadline', '<=', now()->addHours(6))
            ->where('payment_deadline', '>', now());
    }
}
