<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserVehicle extends Model
{
    protected $fillable = ['vehicle_model_id', 'year', 'nickname'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicleModel(): BelongsTo
    {
        return $this->belongsTo(VehicleModel::class);
    }

    public function label(): string
    {
        return $this->vehicleModel->fullName().' '.$this->year;
    }
}
