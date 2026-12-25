<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->user()->store;

        $counts = $store->products()->selectRaw('status, COUNT(*) AS jumlah')->groupBy('status')->pluck('jumlah', 'status');

        return view('seller.dashboard', [
            'store' => $store->load('latestVerification'),
            'toConfirm' => $store->orders()->where('status', 'menunggu_konfirmasi')->with(['items', 'checkout'])->orderBy('confirm_deadline_at')->get(),
            'toShip' => $store->orders()->where('status', 'diproses')->count(),
            'productCounts' => $counts,
            'rejected' => $store->products()->where('status', 'ditolak')->with('latestModeration')->latest('updated_at')->take(5)->get(),
            'conformity' => $store->conformityStats(),
            'rating' => $store->reviewStats(),
        ]);
    }
}
