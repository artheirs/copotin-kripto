<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\UserVehicle;
use App\Models\VehicleModel;
use App\Support\VehicleOptions;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        return view('buyer.vehicles', [
            'vehicles' => $request->user()->vehicles()->with('vehicleModel.brand', 'vehicleModel.type')->latest()->get(),
            'options' => VehicleOptions::payload(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_model_id' => ['required', 'exists:vehicle_models,id'],
            'year' => ['required', 'integer', 'between:1970,'.(now()->year + 1)],
            'nickname' => ['nullable', 'string', 'max:50'],
        ]);

        $model = VehicleModel::findOrFail($data['vehicle_model_id']);
        if ($data['year'] < $model->year_start || ($model->year_end && $data['year'] > $model->year_end)) {
            return back()->withInput()->withErrors(['year' => "{$model->name} diproduksi {$model->year_start} sampai ".($model->year_end ?? 'sekarang').'.']);
        }

        $request->user()->vehicles()->create($data);

        return redirect()->route('vehicles.index')->with('status', 'Kendaraan disimpan. Halaman barang sekarang memberi tahu apakah part cocok.');
    }

    public function destroy(Request $request, UserVehicle $vehicle)
    {
        abort_unless($vehicle->user_id === $request->user()->id, 403);
        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('status', 'Kendaraan dihapus.');
    }
}
