<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['gateway', 'status', 'amount', 'gateway_payment_id', 'gateway_transaction_id', 'payment_url', 'expires_at', 'paid_at', 'last_checked_at'];

    protected $casts = ['expires_at' => 'datetime', 'paid_at' => 'datetime', 'last_checked_at' => 'datetime'];

    public function checkout(): BelongsTo
    {
        return $this->belongsTo(Checkout::class);
    }
}
