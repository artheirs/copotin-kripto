<?php

namespace App\Models;

use App\Support\Label;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    /** Kolom yang kalau diubah membuat listing kembali ke moderasi. */
    public const MODERATED_FIELDS = ['name', 'category_id', 'part_brand', 'part_number', 'description', 'condition_grade', 'has_defects', 'defect_notes', 'completeness', 'functional_status'];

    protected $fillable = [
        'category_id', 'name', 'slug', 'part_brand', 'part_number', 'description', 'price', 'stock',
        'condition_grade', 'has_defects', 'defect_notes', 'completeness', 'functional_status',
        'status', 'published_at', 'submitted_at',
    ];

    protected $casts = [
        'has_defects' => 'boolean',
        'published_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->ofMany('sort_order', 'min');
    }

    public function compatibilities(): HasMany
    {
        return $this->hasMany(ProductCompatibility::class);
    }

    public function moderations(): HasMany
    {
        return $this->hasMany(ListingModeration::class)->latest('created_at');
    }

    public function latestModeration(): HasOne
    {
        return $this->hasOne(ListingModeration::class)->latestOfMany('created_at');
    }

    /** Listing yang boleh dilihat publik: tayang dan tokonya tidak ditangguhkan. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'tayang')
            ->whereHas('store', fn (Builder $q) => $q->where('verification_status', 'disetujui'));
    }

    /** Filter kecocokan kendaraan: model tertentu, opsional tahun. */
    public function scopeFitsVehicle(Builder $query, ?int $modelId, ?int $year): Builder
    {
        if (! $modelId) {
            return $query;
        }

        return $query->whereHas('compatibilities', function (Builder $q) use ($modelId, $year) {
            $q->where('vehicle_model_id', $modelId);
            if ($year) {
                $q->where('year_start', '<=', $year)
                    ->where(fn (Builder $w) => $w->whereNull('year_end')->orWhere('year_end', '>=', $year));
            }
        });
    }

    public function conditionLabel(): string
    {
        return Label::CONDITION[$this->condition_grade] ?? $this->condition_grade;
    }

    public function conditionLevel(): int
    {
        return Label::CONDITION_LEVEL[$this->condition_grade] ?? 0;
    }

    public function functionalLabel(): string
    {
        return Label::FUNCTIONAL[$this->functional_status] ?? $this->functional_status;
    }

    public function listingNumber(): string
    {
        return 'LS-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    /** Ringkasan kecocokan pertama untuk kartu barang. */
    public function fitSummary(): ?string
    {
        $first = $this->compatibilities->first();
        if (! $first) {
            return null;
        }
        $extra = $this->compatibilities->count() - 1;

        return $first->vehicleModel->name.', '.$first->years().($extra > 0 ? " (+{$extra} lainnya)" : '');
    }

    public function isEditableBySeller(): bool
    {
        return ! in_array($this->status, ['diturunkan'], true);
    }
}
