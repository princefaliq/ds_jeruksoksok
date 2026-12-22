<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $settings = [
            // ===== GENERAL =====
            [
                'group' => 'general', 'key' => 'site_name', 'value' => 'My Website',
                'type' => 'text', 'label' => 'Nama Website',
                'description' => 'Nama website yang tampil di header & title.',
                'sort_order' => 1, 'is_public' => true,
            ],
            [
                'group' => 'general', 'key' => 'site_description', 'value' => null,
                'type' => 'textarea', 'label' => 'Deskripsi Website',
                'description' => 'Deskripsi singkat untuk SEO.',
                'sort_order' => 2, 'is_public' => true,
            ],
            [
                'group' => 'general', 'key' => 'site_logo', 'value' => null,
                'type' => 'image', 'label' => 'Logo Website',
                'description' => 'Format PNG/JPG/SVG, max 2MB.',
                'sort_order' => 3, 'is_public' => true,
            ],
            [
                'group'       => 'general',
                'key'         => 'hero_image',
                'value'       => null,
                'type'        => 'image',
                'label'       => 'Gambar Hero',
                'description' => 'Gambar utama bagian atas homepage. Rekomendasi 1920x1080, format JPG/PNG/WebP, max 2MB.',
                'default'     => 'hero-kantor.jpeg',
                'sort_order'  => 4,
                'is_public'   => true,
            ],
            [
                'group'       => 'general',
                'key'         => 'hero_video',
                'value'       => null,
                'type'        => 'video',                      // ← tipe baru (lihat catatan)
                'label'       => 'Video Hero (Desktop)',
                'description' => 'Video background hero untuk desktop. Format MP4 (H.264), rekomendasi 1920x1080, durasi 10-20 detik, max 5MB, tanpa audio.',
                'default'     => null,
                'sort_order'  => 5,
                'is_public'   => true,
            ],
            [
                'group'       => 'general',
                'key'         => 'hero_video_mobile',
                'value'       => null,
                'type'        => 'video',
                'label'       => 'Video Hero (Mobile)',
                'description' => 'Opsional. Video versi mobile (resolusi 1280x720, max 2MB) agar hemat kuota. Kosongkan jika ingin pakai video desktop.',
                'default'     => null,
                'sort_order'  => 6,
                'is_public'   => true,
            ],
            [
                'group'       => 'general',
                'key'         => 'hero_poster',
                'value'       => null,
                'type'        => 'image',
                'label'       => 'Poster Video Hero',
                'description' => 'Gambar fallback yang tampil sebelum video ter-load. Rekomendasi 1920x1080, max 500KB. Jika kosong, gunakan hero_image.',
                'default'     => null,
                'sort_order'  => 7,
                'is_public'   => true,
            ],


            // ===== CONTACT =====
            [
                'group' => 'contact', 'key' => 'email', 'value' => 'info@example.com',
                'type' => 'email', 'label' => 'Email Publik',
                'description' => 'Email yang ditampilkan untuk publik.',
                'sort_order' => 1, 'is_public' => true,
            ],
            [
                'group' => 'contact', 'key' => 'phone', 'value' => '0812-3456-7890',
                'type' => 'text', 'label' => 'No. HP / WhatsApp',
                'description' => 'Nomor telepon yang tampil untuk publik.',
                'sort_order' => 2, 'is_public' => true,
            ],
            [
                'group' => 'contact', 'key' => 'address', 'value' => null,
                'type' => 'textarea', 'label' => 'Alamat Kantor',
                'description' => 'Alamat lengkap kantor.',
                'sort_order' => 3, 'is_public' => true,
            ],
            [
                'group' => 'contact', 'key' => 'maps_url', 'value' => null,
                'type' => 'url', 'label' => 'Google Maps URL',
                'description' => 'Link Google Maps lokasi kantor.',
                'sort_order' => 4, 'is_public' => true,
            ],
            [
                'group'       => 'contact',
                'key'         => 'maps_embed_url',
                'value'       => '<iframe src="https://www.google.com/maps/embed?...', // URL iframe kamu
                'type'        => 'textarea',
                'label'       => 'URL Embed Maps (Iframe)',
                'description' => 'URL dari menu "Share > Embed a map".',
                'sort_order'  => 5,
                'is_public'   => true,
            ],
            [
                'group'       => 'contact',
                'key'         => 'complaint_url',
                'value'       => 'https://kanda.bondowosokab.go.id',
                'type'        => 'url',
                'label'       => 'URL Layanan Pengaduan',
                'description' => 'Link aplikasi pengaduan eksternal (mis. KANDA).',
                'default'     => 'https://kanda.bondowosokab.go.id',
                'sort_order'  => 6,
                'is_public'   => true,
            ],
            [
                'group'       => 'contact',
                'key'         => 'complaint_desc',
                'value'       => 'Sampaikan aspirasi & keluhan Anda',
                'type'        => 'text',
                'label'       => 'Deskripsi Layanan Pengaduan',
                'description' => 'Deskripsi singkat tentang layanan pengaduan.',
                'default'     => 'Sampaikan aspirasi & keluhan Anda',
                'sort_order'  => 7,
                'is_public'   => true,
            ],

            // ===== SOCIAL =====
            [
                'group' => 'social', 'key' => 'facebook_url', 'value' => null,
                'type' => 'url', 'label' => 'Facebook URL',
                'description' => 'Link halaman Facebook.',
                'sort_order' => 1, 'is_public' => true,
            ],
            [
                'group' => 'social', 'key' => 'instagram_url', 'value' => null,
                'type' => 'url', 'label' => 'Instagram URL',
                'description' => 'Link halaman Instagram.',
                'sort_order' => 2, 'is_public' => true,
            ],
            [
                'group' => 'social', 'key' => 'youtube_url', 'value' => null,
                'type' => 'url', 'label' => 'YouTube URL',
                'description' => 'Link channel YouTube.',
                'sort_order' => 3, 'is_public' => true,
            ],
            [
                'group' => 'social', 'key' => 'tiktok_url', 'value' => null,
                'type' => 'url', 'label' => 'TikTok URL',
                'description' => 'Link akun TikTok.',
                'sort_order' => 4, 'is_public' => true,
            ],
            [
                'group' => 'social', 'key' => 'twitter_url', 'value' => null,
                'type' => 'url', 'label' => 'Twitter / X URL',
                'description' => 'Link akun Twitter/X.',
                'sort_order' => 5, 'is_public' => true,
            ],

            // ===== WORK HOURS =====
            [
                'group'       => 'work_hours',
                'key'         => 'work_hours_weekday',          // Senin–Kamis
                'value'       => '08:00 - 15:00',
                'type'        => 'text',
                'label'       => 'Jam Kerja Senin – Kamis',
                'description' => 'Contoh: 08:00 - 15:00.',
                'sort_order'  => 1,
                'is_public'   => true,
            ],
            [
                'group'       => 'work_hours',
                'key'         => 'work_hours_friday',           // Jumat (baru)
                'value'       => '08:00 - 11:00',
                'type'        => 'text',
                'label'       => 'Jam Kerja Jumat',
                'description' => 'Contoh: 08:00 - 11:00 (jam kerja Jumat biasanya lebih pendek).',
                'sort_order'  => 2,
                'is_public'   => true,
            ],
            // Sabtu & Minggu libur → tidak perlu setting

            // ===== SEO =====
            [
                'group' => 'seo', 'key' => 'meta_title', 'value' => null,
                'type' => 'text', 'label' => 'Meta Title',
                'description' => 'Judul default untuk SEO (max 60 karakter).',
                'sort_order' => 1, 'is_public' => true,
            ],
            [
                'group' => 'seo', 'key' => 'meta_description', 'value' => null,
                'type' => 'textarea', 'label' => 'Meta Description',
                'description' => 'Deskripsi default untuk SEO (max 160 karakter).',
                'sort_order' => 2, 'is_public' => true,
            ],
             // ⬇️ TAMBAHKAN BLOK INI ⬇️
             [
                 'group' => 'seo', 'key' => 'og_image', 'value' => null,
                 'type' => 'image', 'label' => 'Gambar Preview (OG Image)',
                 'description' => 'Gambar yang muncul saat link dibagikan di WhatsApp/Facebook. Rekomendasi 1200x630px, max 300KB.',
                 'default' => 'og-default.jpg',
                 'sort_order' => 3, 'is_public' => true,
             ],
            [
                'group' => 'seo', 'key' => 'google_analytics_id', 'value' => null,
                'type' => 'text', 'label' => 'Google Analytics ID',
                'description' => 'Contoh: G-XXXXXXXXXX. Kosongkan jika tidak dipakai.',
                'sort_order' => 4, 'is_public' => false,
            ],
        ];
        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting,
            );
        }
    }
}
