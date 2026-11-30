<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'number', 'invoice_id', 'user_id', 'paid_at', 'amount', 'method', 'proof_path',
        'status', 'note', 'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['paid_at' => 'date', 'verified_at' => 'datetime'];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
