<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilDesa extends Model
{
    protected $guarded = ['id'];
    public static function current(): self
    {
        return static::first() ?? new static([
            'judul_atas'       => 'Sambutan Kepala Desa',
            'judul_utama'      => 'Membangun Desa dengan',
            'judul_highlight'  => 'Transparansi & Pelayanan',
            'konten'           => '',   // ← HTML dari editor
            'kutipan_penutup'  => '',
            'nama_kepala_desa' => 'Nama Kepala Desa',
            'jabatan'          => 'Kepala Desa',
            'foto_kepala_desa' => '',
        ]);
    }
}
