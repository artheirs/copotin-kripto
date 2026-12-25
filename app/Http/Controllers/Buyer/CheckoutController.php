<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Setting;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    private function items(Request $request)
    {
        return $request->user()->cartItems()->with(['product.coverImage', 'product.store'])->get()
            ->filter(fn (CartItem $i) => $i->product !== null);
    }

    public function create(Request $request)
    {
        $items = $this->items($request);
        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $codMax = Setting::int('cod_max_amount', 1000000);
        $groups = $items->groupBy(fn (CartItem $i) => $i->product->store_id)->map(function ($storeItems) use ($codMax) {
            $store = $storeItems->first()->product->store;
            $subtotal = $storeItems->sum(fn ($i) => $i->product->price * $i->quantity);
            $total = $subtotal + $store->shipping_fee;

            return [
                'store' => $store,
                'items' => $storeItems,
                'subtotal' => $subtotal,
                'total' => $total,
                'cod_ok' => $store->cod_enabled && $total <= $codMax,
                'cod_reason' => ! $store->cod_enabled ? 'Toko ini belum menerima COD.' : ($total > $codMax ? 'Total pesanan ke toko ini melebihi batas COD.' : null),
            ];
        });

        return view('buyer.checkout', [
            'groups' => $groups,
            'itemsTotal' => $groups->sum('subtotal'),
            'shippingTotal' => $groups->sum(fn ($g) => $g['store']->shipping_fee),
            'codAvailable' => $groups->every(fn ($g) => $g['cod_ok']),
            'codMax' => $codMax,
            'addresses' => $request->user()->addresses()->orderByDesc('is_primary')->latest()->get(),
        ]);
    }

    public function store(Request $request, OrderService $orders)
    {
        // Pakai alamat tersimpan, atau isi alamat lain secara manual.
        $useSaved = $request->filled('address_id') && $request->input('address_id') !== 'lain';
        $data = $request->validate([
            'address_id' => ['nullable'],
            'recipient_name' => [$useSaved ? 'nullable' : 'required', 'string', 'max:100'],
            'recipient_phone' => [$useSaved ? 'nullable' : 'required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'shipping_address' => [$useSaved ? 'nullable' : 'required', 'string', 'min:15', 'max:500'],
            'payment_method' => ['required', 'in:cod,qris'],
        ], ['recipient_phone.regex' => 'Nomor HP diawali 08 atau +628.', 'shipping_address.min' => 'Tulis alamat lengkap: jalan, kecamatan, kota, dan kode pos.']);

        if ($useSaved) {
            $address = $request->user()->addresses()->findOrFail($data['address_id']);
            $recipient = ['name' => $address->recipient_name, 'phone' => $address->phone, 'address' => $address->fullText()];
        } else {
            $recipient = ['name' => $data['recipient_name'], 'phone' => $data['recipient_phone'], 'address' => $data['shipping_address']];
        }

        $items = $this->items($request);
        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $checkout = $orders->createCheckout($request->user(), $items, $recipient, $data['payment_method']);

        $count = $checkout->orders()->count();

        return redirect()->route('orders.index')->with('status', "Pesanan dibuat ({$count} toko). Penjual punya waktu 1x24 jam untuk mengonfirmasi.");
    }
}
