<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedPersonalData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasEncryptedPersonalData;

    public function encryptedColumns(): array
    {
        return ['recipient_name', 'phone', 'street', 'district', 'postal_code'];
    }

    public function ownerColumn(): string
    {
        return 'user_id';
    }

    protected $fillable = ['label', 'recipient_name', 'phone', 'street', 'district', 'city', 'province', 'postal_code', 'is_primary'];

    protected $casts = ['is_primary' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fullText(): string
    {
        return "{$this->street}, {$this->district}, {$this->city}, {$this->province} {$this->postal_code}";
    }
}
