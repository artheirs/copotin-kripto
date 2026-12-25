<?php

namespace App\Providers;

use App\Models\Complaint;
use App\Models\Product;
use App\Models\SellerVerification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        Model::preventLazyLoading(! app()->isProduction());
        Paginator::defaultView('partials.pagination');

        // Jumlah barang di keranjang untuk ikon header.
        View::composer('components.layouts.app', function ($view) {
            $view->with('cartCount', auth()->check() ? (int) auth()->user()->cartItems()->sum('quantity') : 0);
            $view->with('unreadCount', auth()->check() ? auth()->user()->unreadNotifications()->count() : 0);
        });

        // Angka antrean di menu samping, dihitung dari database (bukan angka tetap).
        View::composer('components.layouts.dashboard', function ($view) {
            $user = auth()->user();
            if ($user?->hasRole('admin')) {
                $view->with('adminCounts', [
                    'verifications' => SellerVerification::where('status', 'menunggu')->count(),
                    'moderation' => Product::where('status', 'menunggu_moderasi')->count(),
                    'complaints' => Complaint::where('status', 'terbuka')->count(),
                ]);
            }
            if ($user?->store) {
                $view->with('sellerCounts', [
                    'orders' => $user->store->orders()->where('status', 'menunggu_konfirmasi')->count(),
                ]);
            }
        });
    }
}
