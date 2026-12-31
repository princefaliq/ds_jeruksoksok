<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Galeri extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
        'urutan'      => 'integer',
    ];

    protected $appends = ['file_url', 'youtube_thumbnail', 'embed_url', 'thumbnail'];

    // ============ Scopes ============
    public function scopeAktif($query)
    {
        return $query->where('is_active', true)->orderBy('urutan')->orderBy('id');
    }

    public function scopeTerurut($query)
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    // Untuk homepage: featured dulu, lalu sisanya, ambil 5
    public function scopeHomepage($query)
    {
        return $query->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('urutan')
            ->orderBy('id');
    }

    // ============ Accessors ============
    public function getFileUrlAttribute(): ?string
    {
        return $this->file
            ? Storage::disk('public')->url($this->file)
            : null;
    }

    public function getYoutubeThumbnailAttribute(): ?string
    {
        if ($this->tipe !== 'video' || !$this->youtube_id) return null;
        return "https://img.youtube.com/vi/{$this->youtube_id}/maxresdefault.jpg";
    }

    public function getEmbedUrlAttribute(): ?string
    {
        if ($this->tipe !== 'video') return null;
        if ($this->url_embed) return $this->url_embed;
        if ($this->youtube_id) return "https://www.youtube.com/embed/{$this->youtube_id}";
        return null;
    }

    // URL gambar utama (untuk image pakai file_url, untuk video pakai thumbnail)
    public function getThumbnailAttribute(): ?string
    {
        return $this->tipe === 'video'
            ? $this->youtube_thumbnail
            : $this->file_url;
    }
}
