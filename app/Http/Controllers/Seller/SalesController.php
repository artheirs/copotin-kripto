<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Riwayat dan ringkasan penjualan. Omzet hanya dari pesanan selesai yang dananya tidak dikembalikan. */
class SalesController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->user()->store;
        $done = $store->orders()->where('status', 'selesai')->where('payment_status', '!=', 'dikembalikan');

        $months = (clone $done)
            ->where('completed_at', '>=', now()->subMonths(5)->startOfMonth())
            ->selectRaw("DATE_FORMAT(completed_at, '%Y-%m') AS bulan, COUNT(*) AS jumlah, SUM(total) AS omzet")
            ->groupBy('bulan')->orderBy('bulan')->get()->keyBy('bulan');

        $series = collect(range(5, 0))->map(function ($ago) use ($months) {
            $d = now()->subMonths($ago)->startOfMonth();
            $row = $months->get($d->format('Y-m'));

            return ['label' => $d->translatedFormat('M Y'), 'jumlah' => (int) ($row->jumlah ?? 0), 'omzet' => (int) ($row->omzet ?? 0)];
        });

        return view('seller.sales', [
            'summary' => [
                'omzet' => (int) (clone $done)->sum('total'),
                'selesai' => (clone $done)->count(),
                'batal' => $store->orders()->where('status', 'dibatalkan')->count(),
                'dikembalikan' => $store->orders()->where('payment_status', 'dikembalikan')->count(),
            ],
            'series' => $series,
            'orders' => $store->orders()->whereIn('status', ['selesai', 'dibatalkan'])
                ->with(['items', 'conformity', 'review'])
                ->orderByDesc(DB::raw('COALESCE(completed_at, cancelled_at, created_at)'))
                ->paginate(15),
        ]);
    }
}
