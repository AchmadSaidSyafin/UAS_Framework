<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Invoice extends Model
{
    public const UNPAID = ['belum_dibayar', 'terlambat'];

    protected $fillable = [
        'number', 'lease_id', 'month', 'year', 'amount', 'issued_at', 'due_date', 'status',
    ];

    protected function casts(): array
    {
        return ['issued_at' => 'date', 'due_date' => 'date'];
    }

    public function lease(): BelongsTo
    {
        return $this->belongsTo(Lease::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function isPayable(): bool
    {
        return in_array($this->status, self::UNPAID, true);
    }

    /** Status dasar (belum dibayar / terlambat) berdasarkan tanggal jatuh tempo. */
    public function baseStatus(): string
    {
        return $this->due_date->lt(Carbon::today()) ? 'terlambat' : 'belum_dibayar';
    }

    /** Tandai tagihan yang lewat jatuh tempo dan belum lunas sebagai Terlambat. */
    public static function markLate(): int
    {
        return static::where('status', 'belum_dibayar')
            ->whereDate('due_date', '<', Carbon::today())
            ->update(['status' => 'terlambat']);
    }

    public function periodLabel(): string
    {
        return \App\Support\Format::month($this->month).' '.$this->year;
    }
}
