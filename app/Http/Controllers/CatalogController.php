<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\VehicleModel;
use App\Support\Label;
use App\Support\VehicleOptions;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'integer'],
            'brand' => ['nullable', 'integer'],
            'model' => ['nullable', 'integer'],
            'year' => ['nullable', 'integer', 'between:1970,2100'],
            'category' => ['nullable', 'string', 'max:100'],
            'condition' => ['nullable', 'array'],
            'condition.*' => ['in:'.implode(',', array_keys(Label::CONDITION))],
            'min' => ['nullable', 'integer', 'min:0'],
            'max' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', 'in:terbaru,termurah,termahal'],
        ]);

        $category = isset($filters['category']) ? Category::where('slug', $filters['category'])->first() : null;
        $model = isset($filters['model']) ? VehicleModel::with('brand')->find($filters['model']) : null;

        $query = Product::published()
            ->with(['coverImage', 'compatibilities.vehicleModel', 'store'])
            ->fitsVehicle($model?->id, $filters['year'] ?? null)
            ->when($filters['q'] ?? null, function ($q, $term) {
                $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")
                    ->orWhere('part_number', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%"));
            })
            ->when(! $model && ($filters['brand'] ?? null), fn ($q) => $q->whereHas('compatibilities.vehicleModel', fn ($m) => $m->where('vehicle_brand_id', $filters['brand'])))
            ->when(! $model && ! ($filters['brand'] ?? null) && ($filters['type'] ?? null), fn ($q) => $q->whereHas('compatibilities.vehicleModel', fn ($m) => $m->where('vehicle_type_id', $filters['type'])))
            ->when($category, fn ($q) => $q->whereIn('category_id', $category->children()->pluck('id')->push($category->id)))
            ->when($filters['condition'] ?? null, fn ($q, $c) => $q->whereIn('condition_grade', $c))
            ->when($filters['min'] ?? null, fn ($q, $v) => $q->where('price', '>=', $v))
            ->when($filters['max'] ?? null, fn ($q, $v) => $q->where('price', '<=', $v));

        match ($filters['sort'] ?? 'terbaru') {
            'termurah' => $query->orderBy('price'),
            'termahal' => $query->orderByDesc('price'),
            default => $query->latest('published_at'),
        };

        return view('catalog.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'filters' => $filters,
            'category' => $category,
            'model' => $model,
            'categories' => Category::whereNull('parent_id')->orderBy('name')->get(),
            'vehicles' => VehicleOptions::payload(),
            'myVehicles' => auth()->user()?->vehicles()->with('vehicleModel.brand')->get() ?? collect(),
        ]);
    }

    public function show(Product $product)
    {
        $isOwner = auth()->id() !== null && $product->store->user_id === auth()->id();
        abort_unless($product->status === 'tayang' && $product->store->isVerified() || $isOwner, 404);

        $product->load(['images', 'category', 'compatibilities.vehicleModel.brand', 'compatibilities.vehicleModel.type', 'store']);

        // Kecocokan dengan kendaraan pembeli yang tersimpan.
        $fit = null;
        if ($user = auth()->user()) {
            foreach ($user->vehicles()->with('vehicleModel.brand')->get() as $vehicle) {
                $match = $product->compatibilities->first(fn ($c) => $c->vehicle_model_id === $vehicle->vehicle_model_id && $c->covers($vehicle->year));
                $fit = ['vehicle' => $vehicle, 'match' => $match];
                if ($match) {
                    break;
                }
            }
        }

        $reviews = \App\Models\Review::query()
            ->whereHas('order', fn ($q) => $q->where('store_id', $product->store_id))
            ->with(['order.checkout.buyer', 'order.conformity'])
            ->latest()->take(4)->get();

        return view('catalog.show', [
            'product' => $product,
            'store' => $product->store,
            'conformity' => $product->store->conformityStats(),
            'rating' => $product->store->reviewStats(),
            'fit' => $fit,
            'reviews' => $reviews,
            'inCart' => auth()->user()?->cartItems()->where('product_id', $product->id)->exists() ?? false,
            'inWishlist' => auth()->user()?->wishlist()->whereKey($product->id)->exists() ?? false,
        ]);
    }
}
