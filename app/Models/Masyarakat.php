<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Masyarakat extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tb_masyarakat';

    protected $primaryKey = 'id_user';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nama_lengkap',
        'username',
        'password',
        'email',
        'is_blocked',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_blocked' => 'boolean',
            'blocked_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Masyarakat $masyarakat) {
            $masyarakat->is_blocked = false;
        });

        static::updating(function (Masyarakat $masyarakat) {
            if ($masyarakat->isDirty('is_blocked') && $masyarakat->is_blocked === true && is_null($masyarakat->blocked_at)) {
                $masyarakat->blocked_at = now();
            }
        });
    }

    public function transactions()
    {
        return $this->hasMany(Transaksi::class, 'id_user', 'id_user');
    }

    public function isBlocked(): bool
    {
        return $this->is_blocked === true;
    }

    public function block(): void
    {
        $this->update([
            'is_blocked' => true,
            'blocked_at' => now(),
        ]);
    }

    public function unblock(): void
    {
        $this->update([
            'is_blocked' => false,
            'blocked_at' => null,
        ]);
    }

    public function hasPendingPayment(): bool
    {
        return $this->transactions()
            ->where('status', 'pending')
            ->where('payment_deadline', '>', now())
            ->exists();
    }

    public function scopeNotBlocked(Builder $query): void
    {
        $query->where('is_blocked', false);
    }

    public function scopeBlocked(Builder $query): void
    {
        $query->where('is_blocked', true);
    }
}
