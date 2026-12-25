<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\Label;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private function own(Request $request, Order $order): void
    {
        abort_unless($order->store_id === $request->user()->store->id, 404);
    }

    public function index(Request $request)
    {
        $status = $request->query('status');

        return view('seller.orders.index', [
            'orders' => $request->user()->store->orders()
                ->when($status && isset(Label::ORDER_STATUS[$status]), fn ($q) => $q->where('status', $status))
                ->with(['items', 'checkout'])
                ->latest()->paginate(15)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(Request $request, Order $order)
    {
        $this->own($request, $order);
        $order->load(['items.product.coverImage', 'histories', 'checkout.buyer', 'conformity.complaint']);

        return view('seller.orders.show', ['order' => $order]);
    }

    public function confirm(Request $request, Order $order, OrderService $service)
    {
        $this->own($request, $order);
        $service->transition($order, 'diproses', 'penjual', 'Penjual mengonfirmasi pesanan');

        return back()->with('status', 'Pesanan '.$order->code.' dikonfirmasi. Kemas barang lalu isi nomor resi.');
    }

    public function reject(Request $request, Order $order, OrderService $service)
    {
        $this->own($request, $order);
        $data = $request->validate(['reason' => ['required', 'string', 'max:255']]);
        $service->transition($order, 'dibatalkan', 'penjual', $data['reason'], ['cancelled_at' => now(), 'cancel_reason' => $data['reason']]);

        return back()->with('status', 'Pesanan '.$order->code.' ditolak. Stok barang dikembalikan.');
    }

    public function ship(Request $request, Order $order, OrderService $service)
    {
        $this->own($request, $order);
        $data = $request->validate([
            'courier' => ['required', 'string', 'max:50'],
            'tracking_number' => ['required', 'string', 'max:60'],
        ]);
        $service->transition($order, 'dikirim', 'penjual', 'Dikirim lewat '.$data['courier'].', resi '.$data['tracking_number'], $data + ['shipped_at' => now()]);

        return back()->with('status', 'Pesanan '.$order->code.' ditandai dikirim.');
    }

    /** COD: penjual mencatat uang sudah diterima dari kurir atau pembeli. */
    public function codPaid(Request $request, Order $order)
    {
        $this->own($request, $order);
        abort_unless($order->payment_status === 'cod_menunggu' && in_array($order->status, ['dikirim', 'diterima', 'selesai'], true), 409);
        $order->update(['payment_status' => 'cod_diterima']);
        $order->histories()->create(['from_status' => $order->status, 'to_status' => $order->status, 'actor_role' => 'penjual', 'actor_id' => $request->user()->id, 'note' => 'Uang COD diterima penjual']);

        return back()->with('status', 'Uang COD untuk '.$order->code.' dicatat sudah diterima.');
    }

    /** COD gagal: pembeli menolak barang saat tiba. Pesanan dibatalkan dan stok kembali. */
    public function codFailed(Request $request, Order $order, OrderService $service)
    {
        $this->own($request, $order);
        abort_unless($order->payment_status === 'cod_menunggu' && $order->status === 'dikirim', 409);
        $data = $request->validate(['reason' => ['required', 'string', 'max:255']]);
        $order->payment_status = 'cod_gagal';
        $service->transition($order, 'dibatalkan', 'penjual', 'COD gagal: '.$data['reason'], ['cancelled_at' => now(), 'cancel_reason' => $data['reason']]);

        return back()->with('status', 'Pesanan '.$order->code.' dicatat COD gagal.');
    }
}
