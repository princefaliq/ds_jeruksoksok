<?php

namespace App\Models;

use App\Concerns\LogsActivityWithContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Cache;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Setting extends Model
{
    use HasFactory, LogsActivityWithContext;

    protected $fillable = [
        'group', 'key', 'value', 'type', 'label',
        'description', 'default', 'is_public', 'sort_order',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Boot — clear cache setiap kali setting diubah
     */
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('settings.all'));
        static::deleted(fn () => Cache::forget('settings.all'));
    }
    /**
     * Ambil semua settings (cached) di-key by `key`.
     */
    public static function allCached(): array
    {
        return Cache::rememberForever('settings.all', function () {
            return static::query()
                ->orderBy('group')
                ->orderBy('sort_order')
                ->get()
                ->map(fn ($s) => $s->toArray())  // ← ubah ke array
                ->keyBy('key')
                ->all();
        });
    }
    /**
     * Ambil value setting berdasarkan key.
     */
    public static function get(string $key, mixed $fallback = null): mixed
    {
        $settings = static::allCached();
        $s = $settings[$key] ?? null;

        if (!$s) return $fallback;

        $raw = $s['value'] ?? $s['default'] ?? null;
        if ($raw === null || $raw === '') return $fallback;

        return match ($s['type']) {
            'boolean' => filter_var($raw, FILTER_VALIDATE_BOOLEAN),
            'json'    => json_decode($raw, true),
            default   => $raw,
        };
    }



    /**
     * Ambil settings yang hanya boleh diakses publik.
     */
    public static function publicCached(): array
    {
        return collect(static::allCached())
            ->filter(fn ($s) => !empty($s['is_public']))
            ->map(fn ($s) => $s['value'] ?? $s['default'] ?? null)
            ->all();
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('setting')
            ->setDescriptionForEvent(fn(string $eventName) => "Setting telah di-{$eventName}");
    }
}
