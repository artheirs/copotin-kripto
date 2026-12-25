<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminActivityLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['admin_id', 'action', 'subject_type', 'subject_id', 'old_values', 'new_values', 'ip_address'];

    protected $casts = ['old_values' => 'array', 'new_values' => 'array'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /** Mencatat tindakan admin (KF log aktivitas). */
    public static function record(string $action, Model $subject, ?array $old = null, ?array $new = null): void
    {
        static::create([
            'admin_id' => auth()->id(),
            'action' => $action,
            'subject_type' => class_basename($subject),
            // Pengaturan memakai kunci teks; nama kuncinya sudah tercatat di old/new_values.
            'subject_id' => is_numeric($subject->getKey()) ? $subject->getKey() : 0,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()->ip(),
        ]);
    }
}
