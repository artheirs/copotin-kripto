<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private function authorizeBuyer(Request $request, Order $order): void
    {
        $order->loadMissing('checkout');
        abort_unless($order->checkout->buyer_id === $request->user()->id, 404);
    }

    public function index(Request $request)
    {
        $orders = Order::whereHas('checkout', fn ($q) => $q->where('buyer_id', $request->user()->id))
            ->with(['store', 'items', 'checkout'])
            ->latest()->paginate(10);

        return view('buyer.orders.index', ['orders' => $orders]);
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeBuyer($request, $order);
        $order->load(['store', 'items.product.coverImage', 'histories', 'conformity.complaint', 'review']);

        return view('buyer.orders.show', ['order' => $order]);
    }

    public function cancel(Request $request, Order $order, OrderService $service)
    {
        $this->authorizeBuyer($request, $order);
        $data = $request->validate(['reason' => ['required', 'string', 'max:255']]);
        $service->transition($order, 'dibatalkan', 'pembeli', $data['reason'], ['cancelled_at' => now(), 'cancel_reason' => $data['reason']]);

        return redirect()->route('orders.show', $order)->with('status', 'Pesanan dibatalkan. Stok barang dikembalikan ke penjual.');
    }

    public function received(Request $request, Order $order, OrderService $service)
    {
        $this->authorizeBuyer($request, $order);
        $service->transition($order, 'diterima', 'pembeli', 'Pembeli menandai barang sudah diterima', ['received_at' => now()]);

        return redirect()->route('orders.show', $order)->with('status', 'Barang ditandai diterima. Sekarang jawab: apakah barangnya sesuai deskripsi?');
    }

    /** Lapis verifikasi ke-4: pembeli menjawab sesuai atau tidak. */
    public function conformity(Request $request, Order $order, OrderService $service)
    {
        $this->authorizeBuyer($request, $order);
        $order->load('conformity');
        abort_unless($order->canAnswerConformity(), 422, 'Batas waktu menjawab sudah lewat atau sudah dijawab.');

        $data = $request->validate([
            'is_conform' => ['required', 'in:1,0'],
            'reason' => ['required_if:is_conform,0', 'nullable', 'string', 'min:10', 'max:1000'],
            'photos' => ['nullable', 'array', 'max:4'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], ['reason.required_if' => 'Tulis bagian mana yang tidak sesuai.']);

        DB::transaction(function () use ($order, $data, $request, $service) {
            $conformity = $order->conformity()->create([
                'is_conform' => $data['is_conform'] === '1',
                'reason' => $data['is_conform'] === '1' ? null : $data['reason'],
            ]);

            foreach ($request->file('photos', []) as $file) {
                $conformity->photos()->create(['path' => $file->store('kesesuaian', 'public')]);
            }

            if ($conformity->is_conform) {
                $service->transition($order, 'selesai', 'pembeli', 'Pembeli: barang sesuai deskripsi', ['completed_at' => now()]);
            } else {
                $conformity->complaint()->create(['status' => 'terbuka']);
                $service->transition($order, 'bermasalah', 'pembeli', 'Pembeli: barang tidak sesuai deskripsi. Laporan dibuka untuk admin');
            }
        });

        return redirect()->route('orders.show', $order)->with('status', $data['is_conform'] === '1'
            ? 'Terima kasih. Jawaban Anda masuk ke persentase kesesuaian toko.'
            : 'Laporan dikirim ke admin. Anda akan melihat keputusannya di halaman ini.');
    }

    public function review(Request $request, Order $order)
    {
        $this->authorizeBuyer($request, $order);
        abort_unless(in_array($order->status, ['selesai'], true) && ! $order->review()->exists(), 422);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);
        $order->review()->create($data);

        return redirect()->route('orders.show', $order)->with('status', 'Ulasan tersimpan.');
    }
}
