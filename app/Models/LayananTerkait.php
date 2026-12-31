<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class LayananTerkait extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan'    => 'integer',
    ];

    protected $appends = ['nomor', 'gambar_url'];

    public function scopeAktif($query)
    {
        return $query->where('is_active', true)->orderBy('urutan')->orderBy('id');
    }

    public function scopeTerurut($query)
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    public function getNomorAttribute(): string
    {
        return str_pad((string) ($this->urutan ?: 0), 2, '0', STR_PAD_LEFT);
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar
            ? Storage::disk('public')->url($this->gambar)
            : null;
    }
}
