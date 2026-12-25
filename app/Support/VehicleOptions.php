<?php

namespace App\Support;

use App\Models\VehicleModel;
use App\Models\VehicleType;

/** Data kendaraan untuk pilihan bertingkat (jenis, merek, model, tahun) di form. */
class VehicleOptions
{
    public static function payload(): array
    {
        $models = VehicleModel::with('brand')->get()
            ->sortBy(fn (VehicleModel $m) => $m->brand->name.' '.$m->name)
            ->map(fn (VehicleModel $m) => [
                'id' => $m->id,
                'type' => $m->vehicle_type_id,
                'brand' => $m->vehicle_brand_id,
                'brand_name' => $m->brand->name,
                'name' => $m->name,
                'year_start' => $m->year_start,
                'year_end' => $m->year_end,
            ])->values();

        return ['models' => $models, 'types' => VehicleType::orderBy('id')->get(['id', 'name'])];
    }
}
