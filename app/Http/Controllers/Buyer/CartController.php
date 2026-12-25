<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->cartItems()
            ->with(['product' => fn ($q) => $q->withTrashed(), 'product.coverImage', 'product.store'])
            ->latest()->get();

        return view('buyer.cart', [
            'groups' => $items->groupBy(fn (CartItem $i) => $i->product->store_id),
            'items' => $items,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::published()->find($data['product_id']);
        if (! $product) {
            return back()->withErrors(['cart' => 'Barang ini sedang tidak dijual.']);
        }
        if ($product->store->user_id === $request->user()->id) {
            return back()->withErrors(['cart' => 'Barang ini berasal dari toko Anda sendiri.']);
        }

        $item = $request->user()->cartItems()->firstOrNew(['product_id' => $product->id]);
        $item->quantity = min(($item->exists ? $item->quantity : 0) + ($data['quantity'] ?? 1), $product->stock);
        $item->save();

        return redirect()->route('cart.index')->with('status', '"'.$product->name.'" masuk keranjang.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);

        if ($data['quantity'] > $cartItem->product->stock) {
            return back()->withErrors(['quantity' => 'Stok "'.$cartItem->product->name.'" tinggal '.$cartItem->product->stock.'.']);
        }
        $cartItem->update($data);

        return redirect()->route('cart.index')->with('status', 'Jumlah diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);
        $cartItem->delete();

        return redirect()->route('cart.index')->with('status', 'Barang dihapus dari keranjang.');
    }
}
