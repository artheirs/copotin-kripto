<?php

namespace App\Models;

use App\Support\Label;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['path', 'angle', 'sort_order', 'width', 'height'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    public function angleLabel(): string
    {
        return Label::ANGLE[$this->angle] ?? $this->angle;
    }
}
