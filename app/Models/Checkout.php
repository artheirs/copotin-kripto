<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedPersonalData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Checkout extends Model
{
    use HasEncryptedPersonalData;

    public function encryptedColumns(): array
    {
        return ['recipient_name', 'recipient_phone', 'shipping_address'];
    }

    public function ownerColumn(): string
    {
        return 'buyer_id';
    }

    protected $fillable = ['code', 'payment_method', 'items_total', 'shipping_total', 'grand_total', 'recipient_name', 'recipient_phone', 'shipping_address'];

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
