<?php

namespace App\Support;

use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Notifications\Pemberitahuan;

/**
 * Satu tempat untuk semua pemicu notifikasi, supaya teks dan tujuannya konsisten.
 * Notifikasi dikirim ke pihak lawan, tidak ke orang yang melakukan aksi.
 */
class Notify
{
    public static function send(?User $user, string $judul, string $isi, string $url, string $jenis = 'info'): void
    {
        if ($user && $user->id !== auth()->id()) {
            $user->notify(new Pemberitahuan($judul, $isi, $url, $jenis));
        }
    }

    private static function buyer(Order $order): ?User
    {
        return $order->checkout()->first()?->buyer()->first();
    }

    private static function seller(Order $order): ?User
    {
        return $order->store()->first()?->user()->first();
    }

    /** Dipanggil OrderService setiap kali status pesanan berubah. */
    public static function orderChanged(Order $order, string $to, string $role, ?string $note): void
    {
        $code = $order->code;
        $buyerUrl = route('orders.show', $order);
        $sellerUrl = route('seller.orders.show', $order);

        match ($to) {
            'diproses' => self::send(self::buyer($order), "Pesanan {$code} dikonfirmasi", 'Penjual sedang mengemas barang Anda.', $buyerUrl, 'ok'),
            'dikirim' => self::send(self::buyer($order), "Pesanan {$code} dikirim", "Lewat {$order->courier}, resi {$order->tracking_number}.", $buyerUrl, 'info'),
            'diterima' => self::send(self::seller($order), "Pesanan {$code} sudah diterima", 'Pembeli menandai barang sudah sampai.', $sellerUrl, 'ok'),
            'bermasalah' => self::send(self::seller($order), "Pesanan {$code} dilaporkan tidak sesuai", 'Admin akan memeriksa laporan pembeli.', $sellerUrl, 'bad'),
            'dibatalkan' => $role === 'pembeli'
                ? self::send(self::seller($order), "Pesanan {$code} dibatalkan pembeli", $note ?? 'Stok barang dikembalikan.', $sellerUrl, 'bad')
                : self::send(self::buyer($order), "Pesanan {$code} dibatalkan", $note ?? 'Stok barang dikembalikan ke penjual.', $buyerUrl, 'bad'),
            'selesai' => self::completed($order, $role, $note, $buyerUrl, $sellerUrl),
            default => null,
        };

        if ($to === 'bermasalah') {
            foreach (User::whereHas('roles', fn ($q) => $q->where('name', 'admin'))->get() as $admin) {
                self::send($admin, "Laporan baru: pesanan {$code}", 'Pembeli menjawab barang tidak sesuai deskripsi.', route('admin.complaints.index'), 'bad');
            }
        }
    }

    private static function completed(Order $order, string $role, ?string $note, string $buyerUrl, string $sellerUrl): void
    {
        if ($role === 'pembeli') {
            self::send(self::seller($order), "Pesanan {$order->code} selesai", 'Pembeli menjawab barang sesuai deskripsi.', $sellerUrl, 'ok');
        } elseif ($role === 'admin') {
            self::send(self::buyer($order), "Laporan pesanan {$order->code} diputuskan", $note ?? '', $buyerUrl, 'info');
            self::send(self::seller($order), "Laporan pesanan {$order->code} diputuskan", $note ?? '', $sellerUrl, 'info');
        } else {
            self::send(self::seller($order), "Pesanan {$order->code} selesai otomatis", 'Pembeli tidak mengonfirmasi dalam batas waktu.', $sellerUrl, 'info');
        }
    }

    public static function newOrder(Order $order): void
    {
        self::send(self::seller($order), "Pesanan baru {$order->code}", 'Konfirmasi dalam 1x24 jam supaya tidak batal otomatis.', route('seller.orders.show', $order), 'wait');
    }

    public static function listingDecision(Product $product, bool $approved, ?string $reason = null): void
    {
        $seller = $product->store()->first()?->user()->first();
        $approved
            ? self::send($seller, 'Listing disetujui', "\"{$product->name}\" sudah tayang di katalog.", route('product.show', $product), 'ok')
            : self::send($seller, 'Listing ditolak', "\"{$product->name}\": {$reason}", route('seller.products.edit', $product->id), 'bad');
    }

    public static function listingTakenDown(Product $product, string $reason): void
    {
        self::send($product->store()->first()?->user()->first(), 'Listing diturunkan admin', "\"{$product->name}\": {$reason}", route('seller.products.index', ['status' => 'diturunkan']), 'bad');
    }

    public static function verificationDecision(Store $store, bool $approved, ?string $reason = null): void
    {
        $approved
            ? self::send($store->user()->first(), 'Verifikasi penjual disetujui', 'Sekarang listing bisa diajukan ke moderasi.', route('seller.products.create'), 'ok')
            : self::send($store->user()->first(), 'Verifikasi penjual ditolak', $reason ?? '', route('seller.verification'), 'bad');
    }
}
