<?php

namespace App\Models;

use App\Concerns\LogsActivityWithContext;
use App\Jobs\GenerateSitemapJob;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Article extends Model
{
    use SoftDeletes, LogsActivityWithContext;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'content',
        'thumbnail', 'figcaption', 'status', 'published_at', 'is_featured', 'views',
    ];

    protected $casts = [
        'is_featured'  => 'boolean',
        'published_at' => 'datetime',
        'views'        => 'integer',
    ];

    // Otomatis di-append saat dikirim ke Inertia
    protected $appends = ['thumbnail_url', 'og_image_url'];
    protected static function booted(): void
    {
        static::saved(function () {
            GenerateSitemapJob::dispatch();
        });
    }
    // ============================================================
    // Relasi
    // ============================================================
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    // ============================================================
    // Accessor: Thumbnail Website (1200×675) — file utama
    // ============================================================
    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->thumbnail) {
            return null;
        }

        return asset('storage/' . $this->thumbnail);
    }

    // ============================================================
    // Accessor: OG Image (1200×630) — untuk share sosmed
    // ============================================================
    public function getOgImageUrlAttribute(): ?string
    {
        if (!$this->thumbnail) {
            return null;
        }

        $dir  = dirname($this->thumbnail);
        $file = basename($this->thumbnail);
        $ogPath = $dir . '/og_' . $file;

        // Fallback: kalau file og tidak ada, pakai file utama
        if (!Storage::disk('public')->exists($ogPath)) {
            return asset('storage/' . $this->thumbnail);
        }

        return asset('storage/' . $ogPath);
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('article') // Beri nama log agar rapi saat difilter
            ->setDescriptionForEvent(fn(string $eventName) => "Artikel telah di-{$eventName}");
    }
    public function getReadingTimeAttribute(): int
    {
        $text = strip_tags($this->content ?? '');
        $words = str_word_count($text);
        return max(1, (int) ceil($words / 200)); // 200 kata/menit
    }
}
