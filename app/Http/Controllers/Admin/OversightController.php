<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Support\Label;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Pengawasan admin: semua listing + turunkan, semua pesanan, pengaturan. */
class OversightController extends Controller
{
    public function products(Request $request)
    {
        $q = $request->query('q');
        $status = $request->query('status');

        return view('admin.products', [
            'products' => Product::with(['coverImage', 'store', 'category'])
                ->when($q, fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%{$q}%")->orWhereHas('store', fn ($s) => $s->where('name', 'like', "%{$q}%"))))
                ->when($status && isset(Label::PRODUCT_STATUS[$status]), fn ($w) => $w->where('status', $status))
                ->latest('updated_at')->paginate(20)->withQueryString(),
            'q' => $q,
            'status' => $status,
        ]);
    }

    /** Menurunkan listing yang melanggar. Penjual tidak bisa menayangkannya lagi. */
    public function takeDown(Request $request, Product $product)
    {
        abort_unless(in_array($product->status, ['tayang', 'nonaktif', 'habis', 'menunggu_moderasi'], true), 409);
        $data = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:255']], [], ['reason' => 'alasan']);

        DB::transaction(function () use ($product, $data) {
            $old = $product->status;
            $product->update(['status' => 'diturunkan']);
            $product->moderations()->create(['admin_id' => auth()->id(), 'decision' => 'ditolak', 'reason_code' => 'lainnya', 'note' => 'Diturunkan: '.$data['reason']]);
            AdminActivityLog::record('turunkan_listing', $product, ['status' => $old], ['status' => 'diturunkan', 'alasan' => $data['reason']]);
            Notify::listingTakenDown($product, $data['reason']);
        });

        return back()->with('status', '"'.$product->name.'" diturunkan dari katalog.');
    }

    public function orders(Request $request)
    {
        $q = $request->query('q');
        $status = $request->query('status');
        $pay = $request->query('bayar');

        return view('admin.orders', [
            'orders' => Order::with(['store', 'checkout.buyer', 'items'])
                ->when($q, fn ($w) => $w->where('code', 'like', "%{$q}%"))
                ->when($status && isset(Label::ORDER_STATUS[$status]), fn ($w) => $w->where('status', $status))
                ->when($pay && isset(Label::PAYMENT_STATUS[$pay]), fn ($w) => $w->where('payment_status', $pay))
                ->latest()->paginate(25)->withQueryString(),
            'q' => $q, 'status' => $status, 'pay' => $pay,
        ]);
    }

    public const SETTINGS = [
        'cod_max_amount' => ['Batas nilai COD per pesanan (Rp)', 'Pesanan di atas angka ini tidak bisa memakai COD.', 50000, 100000000],
        'seller_confirm_hours' => ['Batas penjual mengonfirmasi pesanan (jam)', 'Lewat batas ini pesanan batal otomatis dan stok kembali.', 1, 168],
        'auto_complete_days' => ['Pesanan selesai otomatis setelah dikirim (hari)', 'Kalau pembeli tidak menandai barang diterima.', 1, 30],
        'conformity_min_count' => ['Minimal konfirmasi sebelum persentase kesesuaian tampil', 'Sebelum angka ini tercapai, halaman toko menulis "belum cukup data".', 1, 50],
    ];

    public function settings()
    {
        return view('admin.settings', [
            'settings' => collect(self::SETTINGS)->map(fn ($meta, $key) => ['value' => Setting::int($key), 'meta' => $meta]),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $rules = collect(self::SETTINGS)->mapWithKeys(fn ($m, $k) => [$k => ['required', 'integer', 'between:'.$m[2].','.$m[3]]])->all();
        $names = collect(self::SETTINGS)->mapWithKeys(fn ($m, $k) => [$k => strtolower($m[0])])->all();
        $data = $request->validate($rules, [], $names);

        DB::transaction(function () use ($data) {
            foreach ($data as $key => $value) {
                $setting = Setting::find($key);
                if ((int) $setting->value !== (int) $value) {
                    AdminActivityLog::record('ubah_pengaturan', $setting, [$key => $setting->value], [$key => (string) $value]);
                    $setting->update(['value' => (string) $value]);
                }
            }
        });

        return back()->with('status', 'Pengaturan disimpan dan langsung berlaku.');
    }
}
