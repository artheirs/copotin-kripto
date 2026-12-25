<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

/** Wishlist. Barang yang sudah tidak tayang tetap terlihat dengan keterangan. */
class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('buyer.wishlist', [
            'products' => $request->user()->wishlist()
                ->with(['coverImage', 'compatibilities.vehicleModel', 'store'])
                ->orderByPivot('created_at', 'desc')->get(),
        ]);
    }

    public function toggle(Request $request, Product $product)
    {
        $user = $request->user();
        if ($user->wishlist()->whereKey($product->id)->exists()) {
            $user->wishlist()->detach($product->id);
            $message = '"'.$product->name.'" dihapus dari wishlist.';
        } else {
            abort_unless($product->status === 'tayang', 404);
            $user->wishlist()->attach($product->id, ['created_at' => now()]);
            $message = '"'.$product->name.'" disimpan ke wishlist.';
        }

        return back()->with('status', $message);
    }
}
