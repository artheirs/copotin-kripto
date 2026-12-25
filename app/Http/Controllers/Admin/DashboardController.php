<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Complaint;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerVerification;
use App\Models\Store;
use App\Models\User;

/** Semua angka dihitung dari database saat halaman dibuka. */
class DashboardController extends Controller
{
    public function index()
    {
        $oldestListing = Product::where('status', 'menunggu_moderasi')->oldest('submitted_at')->first();

        return view('admin.dashboard', [
            'queue' => [
                'moderation' => Product::where('status', 'menunggu_moderasi')->count(),
                'verifications' => SellerVerification::where('status', 'menunggu')->count(),
                'complaints' => Complaint::where('status', 'terbuka')->count(),
            ],
            'oldestListing' => $oldestListing,
            'totals' => [
                'users' => User::count(),
                'stores' => Store::where('verification_status', 'disetujui')->count(),
                'live' => Product::where('status', 'tayang')->count(),
                'orders' => Order::count(),
                'done' => Order::where('status', 'selesai')->count(),
            ],
            'logs' => AdminActivityLog::with('admin')->latest('created_at')->take(8)->get(),
        ]);
    }
}
