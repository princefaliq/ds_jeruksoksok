<?php

namespace App\Models;

use App\Concerns\LogsActivityWithContext;
use App\Jobs\GenerateSitemapJob;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;


class Page extends Model
{
    use LogsActivityWithContext;
    protected $fillable = [
        'name',
        'title',
        'slug',
        'content_type',
        'content',
        'pdfs',
    ];
    protected $casts = [
        'pdfs' => 'array', // ✅ INI KUNCI MASALAHNYA
    ];

     protected static function booted(): void
    {
        // Generate slug otomatis saat create / update
        static::saving(function (Page $page) {
            // Selalu sinkronkan slug dari title
            // (kalau kamu mau manual override, cek: if (empty($page->slug)))
            if ($page->isDirty('title') || empty($page->slug)) {
                $page->slug = $page->generateUniqueSlug($page->title);
            }
        });
        static::saved(function () {
            GenerateSitemapJob::dispatch();
        });
    }

    /**
     * Generate slug unik dari title.
     * Contoh: "About Us" → "about-us"
     * Kalau sudah ada: "about-us-2", "about-us-3", dst.
     */
    protected function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->where('id', '!=', $this->id ?? 0)
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('pages')
            ->setDescriptionForEvent(fn(string $eventName) => "Page telah di-{$eventName}");
    }
}
