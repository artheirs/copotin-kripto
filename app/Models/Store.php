<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedPersonalData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Store extends Model
{
    use HasEncryptedPersonalData;

    public function encryptedColumns(): array
    {
        return ['address', 'whatsapp'];
    }

    public function ownerColumn(): string
    {
        return 'user_id';
    }

    protected $fillable = ['name', 'slug', 'description', 'city', 'address', 'whatsapp', 'cod_enabled', 'shipping_fee', 'verification_status', 'verified_at'];

    protected $casts = ['cod_enabled' => 'boolean', 'verified_at' => 'datetime'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(SellerVerification::class);
    }

    public function latestVerification(): HasOne
    {
        return $this->hasOne(SellerVerification::class)->latestOfMany();
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'disetujui';
    }

    /**
     * Persentase kesesuaian: baru ditampilkan setelah jumlah konfirmasi
     * mencapai batas di pengaturan. Dihitung langsung dari tabel conformities.
     *
     * @return array{total:int, conform:int, percent:?int, enough:bool, min:int}
     */
    public function conformityStats(): array
    {
        $row = Conformity::query()
            ->join('orders', 'orders.id', '=', 'conformities.order_id')
            ->where('orders.store_id', $this->id)
            ->selectRaw('COUNT(*) AS total, SUM(conformities.is_conform) AS conform')
            ->first();

        $total = (int) ($row->total ?? 0);
        $conform = (int) ($row->conform ?? 0);
        $min = Setting::int('conformity_min_count', 5);

        return [
            'total' => $total,
            'conform' => $conform,
            'percent' => $total > 0 ? (int) round($conform / $total * 100) : null,
            'enough' => $total >= $min,
            'min' => $min,
        ];
    }

    /** @return array{count:int, average:?float} */
    public function reviewStats(): array
    {
        $row = Review::query()
            ->join('orders', 'orders.id', '=', 'reviews.order_id')
            ->where('orders.store_id', $this->id)
            ->selectRaw('COUNT(*) AS jumlah, AVG(reviews.rating) AS rata')
            ->first();

        $count = (int) ($row->jumlah ?? 0);

        return ['count' => $count, 'average' => $count > 0 ? round((float) $row->rata, 1) : null];
    }

    public function whatsappLink(string $message = ''): string
    {
        $number = preg_replace('/\D/', '', $this->whatsapp);
        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        return 'https://wa.me/'.$number.($message !== '' ? '?text='.rawurlencode($message) : '');
    }
}
