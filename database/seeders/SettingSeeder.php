<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ===== GENERAL =====
            [
                'group' => 'general', 'key' => 'site_name', 'value' => 'Desa Jeruk SokSok',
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
                'group' => 'general', 'key' => 'village_name', 'value' => 'Jeruk SokSok',
                'type' => 'text', 'label' => 'Nama Desa',
                'description' => 'Nama desa yang tampil di header & footer.',
                'sort_order' => 10, 'is_public' => true,
            ],
            // ===== HERO SLIDER BEHAVIOR =====
            [
                'group' => 'general', 'key' => 'hero_autoplay', 'value' => '1',
                'type' => 'boolean', 'label' => 'Autoplay Slider',
                'description' => 'Aktifkan/Matikan autoplay slide otomatis.',
                'sort_order' => 23, 'is_public' => true,
            ],
            [
                'group' => 'general', 'key' => 'hero_interval', 'value' => '5000',
                'type' => 'number', 'label' => 'Interval Autoplay (ms)',
                'description' => 'Durasi per slide dalam milidetik. Contoh: 5000 = 5 detik.',
                'sort_order' => 24, 'is_public' => true,
            ],
            [
                'group' => 'general', 'key' => 'hero_show_arrows', 'value' => '1',
                'type' => 'boolean', 'label' => 'Tampilkan Panah Navigasi',
                'description' => 'Tampilkan tombol prev/next di kiri-kanan slider.',
                'sort_order' => 25, 'is_public' => true,
            ],
            [
                'group' => 'general', 'key' => 'hero_show_dots', 'value' => '1',
                'type' => 'boolean', 'label' => 'Tampilkan Dots Navigasi',
                'description' => 'Tampilkan indikator titik di bawah slider.',
                'sort_order' => 26, 'is_public' => true,
            ],
            [
                'group' => 'general', 'key' => 'hero_overlay_opacity', 'value' => '85',
                'type' => 'number', 'label' => 'Opacity Overlay Gradient (%)',
                'description' => 'Tingkat kegelapan overlay gradient di atas gambar (0-100).',
                'sort_order' => 27, 'is_public' => true,
            ],

            // ===== HERO (Teks saja, gambar dikelola via menu Slider) =====
            [
                'group' => 'general', 'key' => 'hero_badge_text', 'value' => 'Portal Resmi Desa',
                'type' => 'text', 'label' => 'Badge Hero',
                'description' => 'Teks badge kecil di atas judul hero.',
                'sort_order' => 20, 'is_public' => true,
            ],
            [
                'group' => 'general', 'key' => 'hero_title', 'value' => 'Transparansi & Pelayanan Publik',
                'type' => 'text', 'label' => 'Judul Hero',
                'description' => 'Judul utama hero.',
                'sort_order' => 21, 'is_public' => true,
            ],
            [
                'group' => 'general', 'key' => 'hero_subtitle', 'value' => 'Informasi pembangunan, anggaran APBDes, dan kegiatan masyarakat dalam satu portal terpadu.',
                'type' => 'textarea', 'label' => 'Subjudul Hero',
                'description' => 'Deskripsi singkat di bawah judul hero.',
                'sort_order' => 22, 'is_public' => true,
            ],

            // ===== CONTACT =====
            [
                'group' => 'contact', 'key' => 'email', 'value' => 'jeruksoksok2@gmail.com',
                'type' => 'email', 'label' => 'Email Publik',
                'description' => 'Email yang ditampilkan untuk publik.',
                'sort_order' => 1, 'is_public' => true,
            ],
            [
                'group' => 'contact', 'key' => 'phone', 'value' => '(000) 000 000',
                'type' => 'text', 'label' => 'No. Telepon Kantor',
                'description' => 'Nomor telepon kantor desa.',
                'sort_order' => 2, 'is_public' => true,
            ],
            [
                'group' => 'contact', 'key' => 'whatsapp_number', 'value' => '6281234567890',
                'type' => 'text', 'label' => 'Nomor WhatsApp (format 62xxx)',
                'description' => 'Nomor WA untuk tombol FAB. Format: 6281234567890 (tanpa + atau spasi).',
                'sort_order' => 3, 'is_public' => true,
            ],
            [
                'group' => 'contact', 'key' => 'address', 'value' => 'Jl. Sumber Tengah, Desa Jeruk SokSok',
                'type' => 'textarea', 'label' => 'Alamat Kantor',
                'description' => 'Alamat lengkap kantor.',
                'sort_order' => 4, 'is_public' => true,
            ],
            [
                'group' => 'contact', 'key' => 'maps_embed', 'value' => null,
                'type' => 'textarea', 'label' => 'Google Maps Embed (Iframe)',
                'description' => 'Buka Google Maps → cari lokasi → Share → Embed a map → Copy HTML → tempel di sini.',
                'sort_order' => 5, 'is_public' => true,
            ],
            [
                'group' => 'contact', 'key' => 'complaint_url', 'value' => 'https://kanda.bondowosokab.go.id',
                'type' => 'url', 'label' => 'URL Layanan Pengaduan',
                'description' => 'Link aplikasi pengaduan eksternal.',
                'sort_order' => 6, 'is_public' => true,
            ],
            [
                'group' => 'contact', 'key' => 'complaint_desc', 'value' => 'Sampaikan aspirasi & keluhan Anda',
                'type' => 'text', 'label' => 'Deskripsi Layanan Pengaduan',
                'description' => 'Deskripsi singkat tentang layanan pengaduan.',
                'sort_order' => 7, 'is_public' => true,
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

            // ===== WORK HOURS =====
            [
                'group' => 'work_hours', 'key' => 'work_hours_weekday',
                'value' => '08:00 - 15:00',
                'type' => 'text', 'label' => 'Jam Kerja Senin – Kamis',
                'description' => 'Contoh: 08:00 - 15:00.',
                'sort_order' => 1, 'is_public' => true,
            ],
            [
                'group' => 'work_hours', 'key' => 'work_hours_friday',
                'value' => '08:00 - 11:00',
                'type' => 'text', 'label' => 'Jam Kerja Jumat',
                'description' => 'Contoh: 08:00 - 11:00.',
                'sort_order' => 2, 'is_public' => true,
            ],
            [
                'group' => 'work_hours', 'key' => 'work_hours_note',
                'value' => 'Sabtu & Minggu Libur',
                'type' => 'text', 'label' => 'Catatan Hari Libur',
                'description' => 'Catatan tambahan jam kerja.',
                'sort_order' => 3, 'is_public' => true,
            ],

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
            [
                'group' => 'seo', 'key' => 'og_image', 'value' => null,
                'type' => 'image', 'label' => 'Gambar Preview (OG Image)',
                'description' => 'Gambar preview share WhatsApp/Facebook. Rekomendasi 1200x630px.',
                'sort_order' => 3, 'is_public' => true,
            ],
            [
                'group' => 'seo', 'key' => 'google_analytics_id', 'value' => null,
                'type' => 'text', 'label' => 'Google Analytics ID',
                'description' => 'Contoh: G-XXXXXXXXXX. Kosongkan jika tidak dipakai.',
                'sort_order' => 4, 'is_public' => false,
            ],

            // ===== FOOTER =====
            [
                'group' => 'general', 'key' => 'footer_copyright', 'value' => 'Pemerintah Desa Jeruk SokSok',
                'type' => 'text', 'label' => 'Copyright Footer',
                'description' => 'Nama yang tampil di copyright footer.',
                'sort_order' => 30, 'is_public' => true,
            ],
            [
                'group' => 'general', 'key' => 'privacy_policy_url', 'value' => '#',
                'type' => 'url', 'label' => 'URL Privacy Policy',
                'description' => 'Link halaman Privacy Policy.',
                'sort_order' => 31, 'is_public' => true,
            ],
            [
                'group' => 'general', 'key' => 'terms_url', 'value' => '#',
                'type' => 'url', 'label' => 'URL Terms of Service',
                'description' => 'Link halaman Terms of Service.',
                'sort_order' => 32, 'is_public' => true,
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