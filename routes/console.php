<?php

use App\Models\Order;
use App\Models\Setting;
use App\Services\OrderService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
| Aturan batas waktu dijalankan penjadwal supaya tetap jalan
| walaupun tidak ada yang membuka aplikasi. Di server: cron menjalankan schedule:run tiap menit.
*/

// Penjual tidak mengonfirmasi dalam batas waktu, pesanan dibatalkan dan stok kembali.
Artisan::command('pesanan:batalkan-kedaluwarsa', function (OrderService $service) {
    $count = 0;
    Order::where('status', 'menunggu_konfirmasi')
        ->where('confirm_deadline_at', '<', now())
        ->with('items')
        ->each(function (Order $order) use ($service, &$count) {
            $service->transition($order, 'dibatalkan', 'sistem', 'Penjual tidak mengonfirmasi dalam batas waktu', [
                'cancelled_at' => now(),
                'cancel_reason' => 'Penjual tidak mengonfirmasi dalam batas waktu',
            ]);
            $count++;
        });
    $this->info("{$count} pesanan dibatalkan.");
})->purpose('Membatalkan pesanan yang lewat batas konfirmasi penjual');

// Pembeli tidak mengonfirmasi penerimaan, pesanan selesai otomatis. Kesesuaian tidak tercatat.
Artisan::command('pesanan:selesaikan-otomatis', function (OrderService $service) {
    $days = Setting::int('auto_complete_days', 7);
    $count = 0;
    Order::where('status', 'dikirim')
        ->where('shipped_at', '<', now()->subDays($days))
        ->each(function (Order $order) use ($service, $days, &$count) {
            $service->transition($order, 'selesai', 'sistem', "Selesai otomatis {$days} hari setelah dikirim", ['completed_at' => now()]);
            $count++;
        });
    $this->info("{$count} pesanan diselesaikan.");
})->purpose('Menyelesaikan pesanan yang sudah dikirim lebih dari batas hari');

Schedule::command('pesanan:batalkan-kedaluwarsa')->everyFiveMinutes();
Schedule::command('pesanan:selesaikan-otomatis')->hourly();
