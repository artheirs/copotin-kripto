<?php

namespace App\Http\Controllers;

use App\Models\Store;

class StorePageController extends Controller
{
    public function show(Store $store)
    {
        abort_unless($store->isVerified(), 404);

        return view('catalog.store', [
            'store' => $store,
            'products' => $store->products()->published()->with(['coverImage', 'compatibilities.vehicleModel', 'store'])->latest('published_at')->paginate(12),
            'conformity' => $store->conformityStats(),
            'rating' => $store->reviewStats(),
        ]);
    }
}
