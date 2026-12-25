<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    protected $fillable = ['status', 'decided_by', 'decision_note', 'decided_at'];

    protected $casts = ['decided_at' => 'datetime'];

    public function conformity(): BelongsTo
    {
        return $this->belongsTo(Conformity::class);
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
