<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCompatibility extends Model
{
    public $timestamps = false;

    protected $fillable = ['vehicle_model_id', 'year_start', 'year_end'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function vehicleModel(): BelongsTo
    {
        return $this->belongsTo(VehicleModel::class);
    }

    public function years(): string
    {
        if ($this->year_end === null) {
            return $this->year_start.' ke atas';
        }

        return $this->year_start === $this->year_end
            ? (string) $this->year_start
            : $this->year_start.' sampai '.$this->year_end;
    }

    public function covers(int $year): bool
    {
        return $year >= $this->year_start && ($this->year_end === null || $year <= $this->year_end);
    }
}
