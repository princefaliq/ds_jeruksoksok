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

    // ==== Relations ====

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
     * Resolve URL final untuk menu item ini.
     */
    public function getUrlAttribute(): string
    {
        return match ($this->type) {
            'page'  => $this->page ? '/' . ltrim($this->page->slug, '/') : '#',
            'url'   => $this->link ?? '#',
            'path'  => '/' . ltrim($this->link ?? '', '/'),
            default => '#',
        };
    }
    // ==== Scopes ====

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('menu-item')
            ->setDescriptionForEvent(fn(string $eventName) => "Menu Items telah di-{$eventName}");
    }
}
