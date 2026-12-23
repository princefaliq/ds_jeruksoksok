<?php

namespace App\Models;

use App\Concerns\LogsActivityWithContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class MenuItems extends Model
{
    use HasFactory, LogsActivityWithContext;

    protected $fillable = [
        'name',
        'type',
        'link',
        'page_id',
        'parent_id',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    // ===== RELASI =====
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItems::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(MenuItems::class, 'parent_id')->orderBy('order');
    }

    /**
     * Relasi recursive untuk eager-load semua turunan.
     */
    public function childrenRecursive(): HasMany
    {
        return $this->children()->with(['childrenRecursive', 'page']);
    }

    // ===== SCOPE =====
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    // ===== ACCESSOR URL =====
    public function getUrlAttribute(): string
    {
        return match ($this->type) {
            'page'  => $this->page ? '/' . ltrim($this->page->slug, '/') : '#',
            'url'   => $this->link ?? '#',
            'path'  => '/' . ltrim($this->link ?? '', '/'),
            default => '#',
        };
    }

    // ===== METHOD getUrl() — supaya Blade bisa panggil $item->getUrl() =====
    public function getUrl(): string
    {
        return $this->url;
    }

    // ===== METHOD hasChildren() =====
    public function hasChildren(): bool
    {
        if ($this->relationLoaded('children')) {
            return $this->children->isNotEmpty();
        }
        return $this->children()->exists();
    }

    // ===== METHOD isActive() =====
    public function isActive(): bool
    {
        $url = $this->getUrl();
        if ($url === '#') return false;

        // Anchor (#profil) → cek apakah di homepage
        if (str_starts_with($url, '/#')) {
            return url()->current() === url('/');
        }

        $current = url()->current();
        return $current === $url || str_starts_with($current, $url . '/');
    }

    // ===== ACTIVITY LOG =====
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('menu-item')
            ->setDescriptionForEvent(fn(string $eventName) => "Menu Items telah di-{$eventName}");
    }
}