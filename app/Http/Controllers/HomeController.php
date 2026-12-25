<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\VehicleOptions;

class HomeController extends Controller
{
    public function index()
    {
        $latest = Product::published()
            ->with(['coverImage', 'compatibilities.vehicleModel', 'store'])
            ->latest('published_at')->take(8)->get();

        // Barang menempel di subkategori, jadi jumlah per kategori induk = jumlah semua subkategorinya.
        $categories = Category::whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->withCount(['products' => fn ($p) => $p->published()])])
            ->orderBy('name')->get()
            ->each(fn ($c) => $c->setAttribute('products_count', $c->children->sum('products_count')));

        return view('home', [
            'latest' => $latest,
            'categories' => $categories,
            'vehicles' => VehicleOptions::payload(),
            'myVehicles' => auth()->user()?->vehicles()->with('vehicleModel.brand')->get() ?? collect(),
        ]);
    }
}
