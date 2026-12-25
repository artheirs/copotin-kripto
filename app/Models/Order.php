<?php

namespace App\Models;

use App\Support\Label;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'store_id', 'code', 'status', 'payment_status', 'items_total', 'shipping_fee', 'total',
        'courier', 'tracking_number', 'confirm_deadline_at', 'shipped_at', 'received_at',
        'completed_at', 'cancelled_at', 'cancel_reason',
    ];

    protected $casts = [
        'confirm_deadline_at' => 'datetime',
        'shipped_at' => 'datetime',
        'received_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function checkout(): BelongsTo
    {
        return $this->belongsTo(Checkout::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at')->orderBy('id');
    }

    public function conformity(): HasOne
    {
        return $this->hasOne(Conformity::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function buyerId(): int
    {
        return (int) $this->checkout->buyer_id;
    }

    public function statusLabel(): string
    {
        return Label::text(Label::ORDER_STATUS, $this->status);
    }

    public function statusTone(): string
    {
        return Label::tone(Label::ORDER_STATUS, $this->status);
    }

    public function paymentLabel(): string
    {
        return Label::text(Label::PAYMENT_STATUS, $this->payment_status);
    }

    public function paymentTone(): string
    {
        return Label::tone(Label::PAYMENT_STATUS, $this->payment_status);
    }

    /** Batas melapor tidak sesuai: 2x24 jam setelah diterima. */
    public function conformityDeadline(): ?\Illuminate\Support\Carbon
    {
        return $this->received_at?->copy()->addHours(48);
    }

    public function canAnswerConformity(): bool
    {
        return $this->status === 'diterima'
            && $this->conformity === null
            && $this->conformityDeadline()?->isFuture();
    }
}
