<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Checkout;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Support\Notify;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Aturan pesanan.
 * Semua perubahan status lewat transition() supaya riwayatnya tercatat.
 */
class OrderService
{
    /** Transisi yang diizinkan: status asal => [status tujuan => peran yang boleh]. */
    private const FLOW = [
        'menunggu_pembayaran' => ['menunggu_konfirmasi' => ['sistem'], 'dibatalkan' => ['sistem']],
        'menunggu_konfirmasi' => ['diproses' => ['penjual'], 'dibatalkan' => ['penjual', 'pembeli', 'sistem']],
        'diproses' => ['dikirim' => ['penjual']],
        'dikirim' => ['diterima' => ['pembeli'], 'dibatalkan' => ['penjual'], 'selesai' => ['sistem']],
        'diterima' => ['selesai' => ['pembeli'], 'bermasalah' => ['pembeli']],
        'bermasalah' => ['selesai' => ['admin']],
    ];

    public function canTransition(Order $order, string $to, string $role): bool
    {
        return in_array($role, self::FLOW[$order->status][$to] ?? [], true);
    }

    public function transition(Order $order, string $to, string $role, ?string $note = null, array $extra = []): Order
    {
        if (! $this->canTransition($order, $to, $role)) {
            throw ValidationException::withMessages([
                'status' => 'Pesanan berstatus "'.$order->statusLabel().'" tidak bisa diubah ke langkah ini.',
            ]);
        }

        return DB::transaction(function () use ($order, $to, $role, $note, $extra) {
            $from = $order->status;
            $order->fill($extra);
            $order->status = $to;
            $order->save();

            $order->histories()->create([
                'from_status' => $from,
                'to_status' => $to,
                'actor_role' => $role,
                'actor_id' => $role === 'sistem' ? null : auth()->id(),
                'note' => $note,
            ]);

            if ($to === 'dibatalkan') {
                $this->restoreStock($order);
            }

            Notify::orderChanged($order, $to, $role, $note);

            return $order;
        });
    }

    /** Mengembalikan stok saat pesanan dibatalkan. */
    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            $product = Product::withTrashed()->lockForUpdate()->find($item->product_id);
            if (! $product) {
                continue;
            }
            $product->stock += $item->quantity;
            if ($product->status === 'habis') {
                $product->status = 'tayang';
            }
            $product->save();
        }
    }

    /**
     * Membuat satu checkout dari keranjang, dipecah per toko.
     * Stok dikurangi saat checkout dibuat. Pembayaran hanya COD.
     *
     * @param  Collection<int, CartItem>  $items
     */
    public function createCheckout(User $buyer, Collection $items, array $recipient, string $method): Checkout
    {
        if ($method !== 'cod') {
            throw ValidationException::withMessages(['payment_method' => 'Untuk sekarang pembayaran hanya bisa COD.']);
        }

        return DB::transaction(function () use ($buyer, $items, $recipient, $method) {
            $byStore = $items->groupBy(fn (CartItem $item) => $item->product->store_id);
            $codMax = Setting::int('cod_max_amount', 1000000);
            $hours = Setting::int('seller_confirm_hours', 24);

            $lines = [];
            foreach ($byStore as $storeId => $storeItems) {
                $store = $storeItems->first()->product->store;
                $itemsTotal = 0;

                foreach ($storeItems as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);
                    if (! $product || $product->status !== 'tayang' || $product->store->verification_status !== 'disetujui') {
                        throw ValidationException::withMessages(['cart' => "\"{$item->product->name}\" sudah tidak dijual. Hapus dari keranjang dulu."]);
                    }
                    if ($product->stock < $item->quantity) {
                        throw ValidationException::withMessages(['cart' => "Stok \"{$product->name}\" tinggal {$product->stock}. Ubah jumlahnya di keranjang."]);
                    }
                    $itemsTotal += $product->price * $item->quantity;
                    $lines[$storeId]['products'][] = [$product, $item->quantity];
                }

                $total = $itemsTotal + $store->shipping_fee;
                if (! $store->cod_enabled) {
                    throw ValidationException::withMessages(['payment_method' => "Toko {$store->name} belum menerima COD."]);
                }
                if ($total > $codMax) {
                    throw ValidationException::withMessages(['payment_method' => 'Pesanan ke '.$store->name.' melebihi batas COD.']);
                }

                $lines[$storeId]['store'] = $store;
                $lines[$storeId]['items_total'] = $itemsTotal;
            }

            $itemsTotal = array_sum(array_column($lines, 'items_total'));
            $shippingTotal = array_sum(array_map(fn ($l) => $l['store']->shipping_fee, $lines));

            $checkout = new Checkout([
                'code' => $this->code('CO'),
                'payment_method' => $method,
                'items_total' => $itemsTotal,
                'shipping_total' => $shippingTotal,
                'grand_total' => $itemsTotal + $shippingTotal,
                'recipient_name' => $recipient['name'],
                'recipient_phone' => $recipient['phone'],
                'shipping_address' => $recipient['address'],
            ]);
            $checkout->buyer()->associate($buyer);
            $checkout->save();

            foreach ($lines as $line) {
                $store = $line['store'];
                $order = $checkout->orders()->create([
                    'store_id' => $store->id,
                    'code' => $this->code('PS'),
                    'status' => 'menunggu_konfirmasi',
                    'payment_status' => 'cod_menunggu',
                    'items_total' => $line['items_total'],
                    'shipping_fee' => $store->shipping_fee,
                    'total' => $line['items_total'] + $store->shipping_fee,
                    'confirm_deadline_at' => now()->addHours($hours),
                ]);

                foreach ($line['products'] as [$product, $qty]) {
                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'condition_grade' => $product->condition_grade,
                        'unit_price' => $product->price,
                        'quantity' => $qty,
                        'subtotal' => $product->price * $qty,
                    ]);
                    $product->stock -= $qty;
                    if ($product->stock === 0) {
                        $product->status = 'habis';
                    }
                    $product->save();
                }

                $order->histories()->create([
                    'from_status' => null,
                    'to_status' => 'menunggu_konfirmasi',
                    'actor_role' => 'pembeli',
                    'actor_id' => $buyer->id,
                    'note' => 'Checkout COD dibuat',
                ]);
                Notify::newOrder($order);
            }

            CartItem::whereIn('id', $items->pluck('id'))->delete();

            return $checkout;
        });
    }

    private function code(string $prefix): string
    {
        do {
            $code = $prefix.'-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (Order::where('code', $code)->exists() || Checkout::where('code', $code)->exists());

        return $code;
    }
}
