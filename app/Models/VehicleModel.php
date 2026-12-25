<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleModel extends Model
{
    public $timestamps = false;

    protected $fillable = ['vehicle_type_id', 'vehicle_brand_id', 'name', 'year_start', 'year_end'];

    public function type(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(VehicleBrand::class, 'vehicle_brand_id');
    }

    public function compatibilities(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductCompatibility::class);
    }

    public function fullName(): string
    {
        return trim(($this->brand?->name ?? '').' '.$this->name);
    }
}
