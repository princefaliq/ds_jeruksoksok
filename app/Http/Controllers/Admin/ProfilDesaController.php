<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProfilDesaController extends Controller
{
     public function edit()
    {
        $profil = ProfilDesa::current();

        return Inertia::render('profil/Edit', [
            'profil' => [
                'id'               => $profil->id,
                'judul_atas'       => $profil->judul_atas,
                'judul_utama'      => $profil->judul_utama,
                'judul_highlight'  => $profil->judul_highlight,
                'konten'           => $profil->konten ?? '',
                'kutipan_penutup'  => $profil->kutipan_penutup,
                'nama_kepala_desa' => $profil->nama_kepala_desa,
                'jabatan'          => $profil->jabatan,
                'foto_kepala_desa' => $profil->foto_kepala_desa,
                'foto_url'         => $profil->foto_kepala_desa
                    ? Storage::disk('public')->url($profil->foto_kepala_desa)
                    : null,
            ],
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'judul_atas'       => 'required|string|max:100',
            'judul_utama'      => 'required|string|max:150',
            'judul_highlight'  => 'required|string|max:150',
            'konten'           => 'required|string',
            'kutipan_penutup'  => 'nullable|string|max:300',
            'nama_kepala_desa' => 'required|string|max:100',
            'jabatan'          => 'required|string|max:100',
            'foto_kepala_desa' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $profil = ProfilDesa::current();

        if ($request->hasFile('foto_kepala_desa')) {
            if ($profil->foto_kepala_desa && Storage::disk('public')->exists($profil->foto_kepala_desa)) {
                Storage::disk('public')->delete($profil->foto_kepala_desa);
            }
            $data['foto_kepala_desa'] = $request->file('foto_kepala_desa')->store('profil', 'public');
        } else {
            unset($data['foto_kepala_desa']);
        }

        $profil->fill($data)->save();
        return redirect()
            ->route('profil.edit')
        ->with('success', 'Profil desa berhasil diperbarui.');
    }
}
