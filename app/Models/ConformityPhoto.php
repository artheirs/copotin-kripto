<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ConformityPhoto extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['path'];

    public function conformity(): BelongsTo
    {
        return $this->belongsTo(Conformity::class);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
