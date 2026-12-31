<script setup lang="ts">
import { ref, computed } from 'vue';
import { Search, X } from '@lucide/vue';
import { Input } from '@/components/ui/input';

const props = defineProps<{
    modelValue: string;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

interface IconItem {
    class: string;
    label: string;
    category: string;
}

// ============ Daftar ikon FontAwesome (dikelompokkan) ============
const icons: IconItem[] = [
    // ---- Pemerintahan & Desa ----
    { class: 'fa-solid fa-building-columns', label: 'Pemerintahan', category: 'Pemerintahan' },
    { class: 'fa-solid fa-landmark', label: 'Kantor Desa', category: 'Pemerintahan' },
    { class: 'fa-solid fa-landmark-dome', label: 'Balai Desa', category: 'Pemerintahan' },
    { class: 'fa-solid fa-building', label: 'Gedung', category: 'Pemerintahan' },
    { class: 'fa-solid fa-city', label: 'Kota', category: 'Pemerintahan' },
    { class: 'fa-solid fa-house', label: 'Rumah', category: 'Pemerintahan' },
    { class: 'fa-solid fa-house-chimney', label: 'Rumah Warga', category: 'Pemerintahan' },
    { class: 'fa-solid fa-map-location-dot', label: 'Peta', category: 'Pemerintahan' },
    { class: 'fa-solid fa-map', label: 'Wilayah', category: 'Pemerintahan' },
    { class: 'fa-solid fa-location-dot', label: 'Lokasi', category: 'Pemerintahan' },
    { class: 'fa-solid fa-flag', label: 'Bendera', category: 'Pemerintahan' },
    { class: 'fa-solid fa-scale-balanced', label: 'Hukum', category: 'Pemerintahan' },
    { class: 'fa-solid fa-gavel', label: 'Peraturan', category: 'Pemerintahan' },
    { class: 'fa-solid fa-shield-halved', label: 'Keamanan', category: 'Pemerintahan' },
    { class: 'fa-solid fa-user-tie', label: 'Pejabat', category: 'Pemerintahan' },

    // ---- Data & Statistik ----
    { class: 'fa-solid fa-chart-line', label: 'Statistik', category: 'Data' },
    { class: 'fa-solid fa-chart-pie', label: 'Data', category: 'Data' },
    { class: 'fa-solid fa-chart-column', label: 'Grafik', category: 'Data' },
    { class: 'fa-solid fa-chart-bar', label: 'Diagram', category: 'Data' },
    { class: 'fa-solid fa-database', label: 'Database', category: 'Data' },
    { class: 'fa-solid fa-table', label: 'Tabel', category: 'Data' },
    { class: 'fa-solid fa-table-list', label: 'Daftar', category: 'Data' },
    { class: 'fa-solid fa-magnifying-glass-chart', label: 'Analisis', category: 'Data' },
    { class: 'fa-solid fa-clipboard-list', label: 'Formulir', category: 'Data' },
    { class: 'fa-solid fa-clipboard-check', label: 'Checklist', category: 'Data' },

    // ---- Keuangan & Administrasi ----
    { class: 'fa-solid fa-file-invoice-dollar', label: 'Keuangan', category: 'Keuangan' },
    { class: 'fa-solid fa-file-invoice', label: 'Invoice', category: 'Keuangan' },
    { class: 'fa-solid fa-money-bill', label: 'Uang', category: 'Keuangan' },
    { class: 'fa-solid fa-money-bill-wave', label: 'Anggaran', category: 'Keuangan' },
    { class: 'fa-solid fa-money-check-dollar', label: 'Cek', category: 'Keuangan' },
    { class: 'fa-solid fa-coins', label: 'Koin', category: 'Keuangan' },
    { class: 'fa-solid fa-wallet', label: 'Dompet', category: 'Keuangan' },
    { class: 'fa-solid fa-piggy-bank', label: 'Tabungan', category: 'Keuangan' },
    { class: 'fa-solid fa-receipt', label: 'Kuitansi', category: 'Keuangan' },
    { class: 'fa-solid fa-calculator', label: 'Kalkulator', category: 'Keuangan' },
    { class: 'fa-solid fa-file-contract', label: 'Kontrak', category: 'Keuangan' },
    { class: 'fa-solid fa-file-signature', label: 'Tanda Tangan', category: 'Keuangan' },

    // ---- Kependudukan ----
    { class: 'fa-solid fa-id-card', label: 'KTP', category: 'Kependudukan' },
    { class: 'fa-solid fa-id-card-clip', label: 'Identitas', category: 'Kependudukan' },
    { class: 'fa-solid fa-id-badge', label: 'Badge', category: 'Kependudukan' },
    { class: 'fa-solid fa-address-card', label: 'Kartu Alamat', category: 'Kependudukan' },
    { class: 'fa-solid fa-users', label: 'Warga', category: 'Kependudukan' },
    { class: 'fa-solid fa-users-gear', label: 'SDM', category: 'Kependudukan' },
    { class: 'fa-solid fa-user-group', label: 'Kelompok', category: 'Kependudukan' },
    { class: 'fa-solid fa-user-plus', label: 'Tambah Warga', category: 'Kependudukan' },
    { class: 'fa-solid fa-baby', label: 'Kelahiran', category: 'Kependudukan' },
    { class: 'fa-solid fa-person-cane', label: 'Lansia', category: 'Kependudukan' },
    { class: 'fa-solid fa-children', label: 'Anak', category: 'Kependudukan' },
    { class: 'fa-solid fa-people-roof', label: 'Keluarga', category: 'Kependudukan' },

    // ---- Sosial & Bantuan ----
    { class: 'fa-solid fa-hand-holding-dollar', label: 'Bantuan', category: 'Sosial' },
    { class: 'fa-solid fa-hand-holding-heart', label: 'Sosial', category: 'Sosial' },
    { class: 'fa-solid fa-hand-holding-medical', label: 'Bantuan Medis', category: 'Sosial' },
    { class: 'fa-solid fa-handshake', label: 'Kerjasama', category: 'Sosial' },
    { class: 'fa-solid fa-handshake-angle', label: 'Relawan', category: 'Sosial' },
    { class: 'fa-solid fa-heart', label: 'Kasih', category: 'Sosial' },
    { class: 'fa-solid fa-heart-pulse', label: 'Kesehatan', category: 'Sosial' },
    { class: 'fa-solid fa-house-medical', label: 'Poskesdes', category: 'Sosial' },
    { class: 'fa-solid fa-briefcase-medical', label: 'Medis', category: 'Sosial' },
    { class: 'fa-solid fa-wheelchair', label: 'Disabilitas', category: 'Sosial' },

    // ---- Pengaduan & Komunikasi ----
    { class: 'fa-solid fa-bullhorn', label: 'Pengaduan', category: 'Komunikasi' },
    { class: 'fa-solid fa-comments', label: 'Diskusi', category: 'Komunikasi' },
    { class: 'fa-solid fa-comment-dots', label: 'Pesan', category: 'Komunikasi' },
    { class: 'fa-solid fa-envelope', label: 'Surat', category: 'Komunikasi' },
    { class: 'fa-solid fa-envelope-open-text', label: 'Surat Terbuka', category: 'Komunikasi' },
    { class: 'fa-solid fa-phone', label: 'Kontak', category: 'Komunikasi' },
    { class: 'fa-solid fa-mobile-screen', label: 'Mobile', category: 'Komunikasi' },
    { class: 'fa-solid fa-headset', label: 'Layanan', category: 'Komunikasi' },
    { class: 'fa-solid fa-tower-broadcast', label: 'Siaran', category: 'Komunikasi' },
    { class: 'fa-solid fa-rss', label: 'Berlangganan', category: 'Komunikasi' },
    { class: 'fa-solid fa-share-nodes', label: 'Bagikan', category: 'Komunikasi' },

    // ---- Pendidikan & Budaya ----
    { class: 'fa-solid fa-graduation-cap', label: 'Pendidikan', category: 'Pendidikan' },
    { class: 'fa-solid fa-school', label: 'Sekolah', category: 'Pendidikan' },
    { class: 'fa-solid fa-book', label: 'Buku', category: 'Pendidikan' },
    { class: 'fa-solid fa-book-open', label: 'Perpustakaan', category: 'Pendidikan' },
    { class: 'fa-solid fa-chalkboard-user', label: 'Guru', category: 'Pendidikan' },
    { class: 'fa-solid fa-masks-theater', label: 'Budaya', category: 'Pendidikan' },
    { class: 'fa-solid fa-mosque', label: 'Ibadah', category: 'Pendidikan' },
    { class: 'fa-solid fa-church', label: 'Gereja', category: 'Pendidikan' },

    // ---- Ekonomi & UMKM ----
    { class: 'fa-solid fa-store', label: 'UMKM', category: 'Ekonomi' },
    { class: 'fa-solid fa-shop', label: 'Toko', category: 'Ekonomi' },
    { class: 'fa-solid fa-cart-shopping', label: 'Belanja', category: 'Ekonomi' },
    { class: 'fa-solid fa-basket-shopping', label: 'Pasar', category: 'Ekonomi' },
    { class: 'fa-solid fa-seedling', label: 'Pertanian', category: 'Ekonomi' },
    { class: 'fa-solid fa-wheat-awn', label: 'Padi', category: 'Ekonomi' },
    { class: 'fa-solid fa-tractor', label: 'Traktor', category: 'Ekonomi' },
    { class: 'fa-solid fa-fish', label: 'Perikanan', category: 'Ekonomi' },
    { class: 'fa-solid fa-industry', label: 'Industri', category: 'Ekonomi' },
    { class: 'fa-solid fa-truck', label: 'Logistik', category: 'Ekonomi' },
    { class: 'fa-solid fa-box', label: 'Produk', category: 'Ekonomi' },
    { class: 'fa-solid fa-tags', label: 'Harga', category: 'Ekonomi' },

    // ---- Infrastruktur & Lingkungan ----
    { class: 'fa-solid fa-road', label: 'Jalan', category: 'Infrastruktur' },
    { class: 'fa-solid fa-bridge', label: 'Jembatan', category: 'Infrastruktur' },
    { class: 'fa-solid fa-water', label: 'Air', category: 'Infrastruktur' },
    { class: 'fa-solid fa-faucet', label: 'PDAM', category: 'Infrastruktur' },
    { class: 'fa-solid fa-bolt', label: 'Listrik', category: 'Infrastruktur' },
    { class: 'fa-solid fa-lightbulb', label: 'Penerangan', category: 'Infrastruktur' },
    { class: 'fa-solid fa-trash', label: 'Sampah', category: 'Infrastruktur' },
    { class: 'fa-solid fa-recycle', label: 'Daur Ulang', category: 'Infrastruktur' },
    { class: 'fa-solid fa-tree', label: 'Pohon', category: 'Infrastruktur' },
    { class: 'fa-solid fa-mountain-sun', label: 'Alam', category: 'Infrastruktur' },

    // ---- Teknologi & Digital ----
    { class: 'fa-solid fa-globe', label: 'Website', category: 'Digital' },
    { class: 'fa-solid fa-laptop', label: 'Komputer', category: 'Digital' },
    { class: 'fa-solid fa-mobile-screen-button', label: 'Aplikasi', category: 'Digital' },
    { class: 'fa-solid fa-qrcode', label: 'QR Code', category: 'Digital' },
    { class: 'fa-solid fa-wifi', label: 'Internet', category: 'Digital' },
    { class: 'fa-solid fa-cloud', label: 'Cloud', category: 'Digital' },
    { class: 'fa-solid fa-server', label: 'Server', category: 'Digital' },
    { class: 'fa-solid fa-shield', label: 'Keamanan Digital', category: 'Digital' },
    { class: 'fa-solid fa-download', label: 'Download', category: 'Digital' },
    { class: 'fa-solid fa-file-arrow-down', label: 'Unduh', category: 'Digital' },

    // ---- Dokumen & Umum ----
    { class: 'fa-solid fa-file', label: 'Dokumen', category: 'Umum' },
    { class: 'fa-solid fa-file-lines', label: 'Teks', category: 'Umum' },
    { class: 'fa-solid fa-file-pdf', label: 'PDF', category: 'Umum' },
    { class: 'fa-solid fa-file-word', label: 'Word', category: 'Umum' },
    { class: 'fa-solid fa-file-excel', label: 'Excel', category: 'Umum' },
    { class: 'fa-solid fa-file-image', label: 'Gambar', category: 'Umum' },
    { class: 'fa-solid fa-folder', label: 'Folder', category: 'Umum' },
    { class: 'fa-solid fa-folder-open', label: 'Arsip', category: 'Umum' },
    { class: 'fa-solid fa-newspaper', label: 'Berita', category: 'Umum' },
    { class: 'fa-solid fa-calendar-days', label: 'Jadwal', category: 'Umum' },
    { class: 'fa-solid fa-clock', label: 'Waktu', category: 'Umum' },
    { class: 'fa-solid fa-bell', label: 'Notifikasi', category: 'Umum' },
    { class: 'fa-solid fa-circle-info', label: 'Informasi', category: 'Umum' },
    { class: 'fa-solid fa-circle-question', label: 'Bantuan', category: 'Umum' },
    { class: 'fa-solid fa-star', label: 'Unggulan', category: 'Umum' },
    { class: 'fa-solid fa-thumbs-up', label: 'Apresiasi', category: 'Umum' },
    { class: 'fa-solid fa-award', label: 'Penghargaan', category: 'Umum' },
    { class: 'fa-solid fa-trophy', label: 'Juara', category: 'Umum' },
    { class: 'fa-solid fa-camera', label: 'Galeri', category: 'Umum' },
    { class: 'fa-solid fa-video', label: 'Video', category: 'Umum' },
    { class: 'fa-solid fa-layer-group', label: 'Lainnya', category: 'Umum' },
];

// ============ State ============
const search = ref('');
const activeCategory = ref<string>('Semua');

// ============ Kategori unik ============
const categories = computed(() => {
    const set = new Set(icons.map((i) => i.category));
    return ['Semua', ...Array.from(set)];
});

// ============ Filter ============
const filtered = computed(() => {
    const q = search.value.toLowerCase().trim();
    return icons.filter((i) => {
        const matchCat = activeCategory.value === 'Semua' || i.category === activeCategory.value;
        const matchSearch =
            !q ||
            i.label.toLowerCase().includes(q) ||
            i.class.toLowerCase().includes(q);
        return matchCat && matchSearch;
    });
});

// ============ Aksi ============
const select = (cls: string) => {
    emit('update:modelValue', cls);
};

const clear = () => {
    emit('update:modelValue', '');
};

const countByCategory = (cat: string) =>
    cat === 'Semua' ? icons.length : icons.filter((i) => i.category === cat).length;
</script>

<template>
    <div class="border-2 border-gray-200 dark:border-gray-600 rounded-xl p-3 bg-white dark:bg-gray-900">
        <!-- Preview terpilih -->
        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300 flex items-center justify-center text-lg">
                    <i :class="modelValue || 'fa-solid fa-layer-group'"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-700 dark:text-gray-300">
                        {{ modelValue ? 'Ikon terpilih' : 'Belum pilih ikon' }}
                    </p>
                    <p class="text-[10px] font-mono text-gray-400 dark:text-gray-500">
                        {{ modelValue || '—' }}
                    </p>
                </div>
            </div>
            <button
                v-if="modelValue"
                type="button"
                @click="clear"
                class="p-1.5 rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition"
                title="Hapus pilihan"
            >
                <X class="w-4 h-4" />
            </button>
        </div>

        <!-- Search + info jumlah -->
        <div class="flex items-center gap-2 mb-3">
            <div class="relative flex-1">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                <Input
                    v-model="search"
                    type="text"
                    placeholder="Cari ikon (mis. keuangan, user, chart)..."
                    class="pl-9 h-9 text-sm border-gray-200 dark:border-gray-600"
                />
            </div>
            <span class="text-[10px] text-gray-400 whitespace-nowrap">
                {{ filtered.length }} / {{ icons.length }}
            </span>
        </div>

        <!-- Kategori tabs -->
        <div class="flex flex-wrap gap-1.5 mb-3">
            <button
                v-for="cat in categories"
                :key="cat"
                type="button"
                @click="activeCategory = cat"
                class="px-2.5 py-1 text-[11px] font-medium rounded-full transition whitespace-nowrap"
                :class="[
                    activeCategory === cat
                        ? 'bg-blue-600 text-white shadow-sm'
                        : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900/30 hover:text-blue-600'
                ]"
            >
                {{ cat }}
                <span class="opacity-60">({{ countByCategory(cat) }})</span>
            </button>
        </div>

        <!-- Grid ikon -->
        <div class="grid grid-cols-6 sm:grid-cols-10 gap-1.5 max-h-64 overflow-y-auto pr-1">
            <button
                v-for="icon in filtered"
                :key="icon.class"
                type="button"
                @click="select(icon.class)"
                :title="`${icon.label} — ${icon.class}`"
                class="aspect-square rounded-lg flex items-center justify-center text-base transition hover:scale-105"
                :class="[
                    modelValue === icon.class
                        ? 'bg-blue-600 text-white shadow-md shadow-blue-500/30 ring-2 ring-blue-300'
                        : 'bg-gray-50 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-blue-900/30 hover:text-blue-600'
                ]"
            >
                <i :class="icon.class"></i>
            </button>
        </div>

        <!-- Kosong -->
        <p v-if="!filtered.length" class="text-center text-xs text-gray-400 py-6">
            <i class="fa-solid fa-magnifying-glass-minus text-2xl block mb-2 opacity-40"></i>
            Ikon tidak ditemukan. Coba kata kunci lain.
        </p>
    </div>
</template>