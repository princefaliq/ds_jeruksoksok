<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Pen, Trash, Plus, Search, X, Images, Eye, EyeOff,
    ArrowUp, ArrowDown, Star, Film, Image as ImageIcon,
} from '@lucide/vue';
import { ref, watch } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { usePermission } from '@/composables/usePermission';

const { can } = usePermission();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Galeri', href: '/admin/galeri' }],
    },
});

interface GaleriItem {
    id: number;
    judul: string;
    tipe: 'image' | 'video';
    file: string | null;
    file_url: string | null;
    youtube_id: string | null;
    youtube_thumbnail: string | null;
    thumbnail: string | null;
    is_featured: boolean;
    urutan: number;
    is_active: boolean;
    created_at: string;
}

const props = defineProps<{
    items: {
        data: GaleriItem[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
        from: number; to: number; total: number;
        current_page: number; last_page: number; per_page: number;
        first_page_url: string; last_page_url: string;
        next_page_url: string | null; prev_page_url: string | null;
        path: string;
    };
    filters: { search?: string; tipe?: string; status?: string };
}>();

const { confirmDelete, confirmAction } = useSweetAlert();

const localItems = ref<GaleriItem[]>([...props.items.data]);
watch(() => props.items.data, (v) => { localItems.value = [...v]; }, { deep: true });

const search = ref(props.filters.search ?? '');
const tipe = ref(props.filters.tipe ?? '');
const status = ref(props.filters.status ?? '');

// ============ Helpers ============
const formatDate = (d: string | null) => {
    if (!d) return '—';
    return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
};

const statusBadge = (a: boolean) => a
    ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300'
    : 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300';

const statusLabel = (a: boolean) => (a ? 'Aktif' : 'Nonaktif');

// ============ Filters ============
const performSearch = () => {
    router.get('/admin/galeri', {
        search: search.value || undefined,
        tipe: tipe.value || undefined,
        status: status.value || undefined,
    }, { preserveState: true, preserveScroll: true, replace: true });
};

let t: ReturnType<typeof setTimeout> | null = null;
watch(search, () => { if (t) clearTimeout(t); t = setTimeout(performSearch, 300); });
watch([tipe, status], performSearch);

const clearSearch = () => { search.value = ''; };
const hasActiveFilters = () => !!search.value || !!tipe.value || !!status.value;
const clearAllFilters = () => { search.value = ''; tipe.value = ''; status.value = ''; };

// ============ Reorder (optimistic) ============
const reordering = ref<number | null>(null);

const move = (index: number, direction: -1 | 1) => {
    const target = index + direction;
    if (target < 0 || target >= localItems.value.length) return;
    const current = localItems.value[index];

    const arr = [...localItems.value];
    [arr[index], arr[target]] = [arr[target], arr[index]];
    localItems.value = arr;

    reordering.value = current.id;
    router.patch('/admin/galeri/reorder',
        { id: current.id, direction: direction === -1 ? 'up' : 'down' },
        {
            preserveScroll: true, preserveState: true, only: [],
            onSuccess: () => { reordering.value = null; },
            onError: () => {
                const rev = [...localItems.value];
                [rev[index], rev[target]] = [rev[target], rev[index]];
                localItems.value = rev;
                reordering.value = null;
            },
        },
    );
};

// ============ Delete ============
const deleteItem = (id: number, judul: string) => {
    confirmDelete(judul, () => {
        router.delete(`/admin/galeri/${id}`, {
            preserveScroll: true,
            onSuccess: () => { localItems.value = localItems.value.filter(i => i.id !== id); },
        });
    });
};

// ============ Toggle Active ============
const toggleActive = (item: GaleriItem) => {
    const prev = item.is_active;
    item.is_active = !prev;
    router.patch(`/admin/galeri/${item.id}/toggle-active`, {}, {
        preserveScroll: true, preserveState: true,
        onError: () => { item.is_active = prev; },
    });
};

// ============ Toggle Featured ============
const toggleFeatured = (item: GaleriItem) => {
    confirmAction(
        'Media Utama',
        item.is_featured
            ? `Batalkan "${item.judul}" sebagai media utama?`
            : `Jadikan "${item.judul}" sebagai media utama?`,
        () => {
            router.patch(`/admin/galeri/${item.id}/toggle-featured`, {}, {
                preserveScroll: true, preserveState: true,
                onSuccess: () => {
                    // refresh daftar karena featured hanya 1
                    router.reload({ only: ['items'] });
                },
            });
        },
    );
};

const nomorOf = (item: GaleriItem) => String(item.urutan ?? 0).padStart(2, '0');
</script>

<template>
    <Head title="Galeri" />

    <div class="p-6">
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Galeri Desa</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Kelola foto & video galeri desa
            </p>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-6">
            <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                <Link
                    v-if="can('galeri.create')"
                    href="/admin/galeri/create"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition whitespace-nowrap w-full lg:w-auto shrink-0"
                >
                    <Plus class="w-4 h-4" />
                    Add Media
                </Link>
            </div>

            <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                <select v-model="tipe" class="w-full sm:w-36 py-2 px-3 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <option value="">Semua Tipe</option>
                    <option value="image">Foto</option>
                    <option value="video">Video</option>
                </select>

                <select v-model="status" class="w-full sm:w-40 py-2 px-3 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>

                <div class="relative w-full sm:w-64">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    <input v-model="search" type="text" placeholder="Cari media..."
                           class="w-full pl-10 pr-10 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    <button v-if="search" @click="clearSearch" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <X class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </div>

        <div v-if="hasActiveFilters()" class="mb-4">
            <button type="button" @click="clearAllFilters"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                <X class="w-3.5 h-3.5" /> Reset semua filter
            </button>
        </div>

        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 w-20">Urutan</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Media</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Tipe</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Status</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Created</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="(item, index) in localItems" :key="item.id"
                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">

                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1.5">
                            <div class="flex flex-col">
                                <button type="button"
                                        :disabled="index === 0 || reordering === item.id"
                                        @click="move(index, -1)"
                                        class="p-0.5 rounded text-gray-400 hover:text-blue-600 hover:bg-blue-50 disabled:opacity-30 disabled:cursor-not-allowed">
                                    <ArrowUp class="w-3.5 h-3.5" />
                                </button>
                                <button type="button"
                                        :disabled="index === localItems.length - 1 || reordering === item.id"
                                        @click="move(index, 1)"
                                        class="p-0.5 rounded text-gray-400 hover:text-blue-600 hover:bg-blue-50 disabled:opacity-30 disabled:cursor-not-allowed">
                                    <ArrowDown class="w-3.5 h-3.5" />
                                </button>
                            </div>
                            <span class="text-xs font-black text-gray-300 dark:text-gray-600">{{ nomorOf(item) }}</span>
                        </div>
                    </td>

                    <td class="px-4 py-3 min-w-[280px]">
                        <div class="flex items-center gap-3">
                            <div class="w-14 h-14 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700 shrink-0 flex items-center justify-center">
                                <img v-if="item.thumbnail" :src="item.thumbnail" :alt="item.judul"
                                     class="w-full h-full object-cover" loading="lazy" />
                                <ImageIcon v-else class="w-5 h-5 text-gray-400" />
                            </div>
                            <div class="flex flex-col min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-gray-900 dark:text-white font-medium truncate max-w-[220px]">
                                        {{ item.judul }}
                                    </span>
                                    <Star v-if="item.is_featured"
                                          class="w-3.5 h-3.5 text-yellow-500 fill-yellow-500 shrink-0"
                                          title="Media Utama" />
                                </div>
                                <span class="text-xs text-gray-400 truncate max-w-[220px]">
                                    {{ item.tipe === 'video' ? `YouTube: ${item.youtube_id}` : (item.file || '—') }}
                                </span>
                            </div>
                        </div>
                    </td>

                    <td class="px-4 py-3">
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-medium"
                              :class="item.tipe === 'video'
                                ? 'bg-rose-100 dark:bg-rose-900/30 text-rose-800 dark:text-rose-300'
                                : 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300'">
                            <component :is="item.tipe === 'video' ? Film : ImageIcon" class="w-3 h-3" />
                            {{ item.tipe === 'video' ? 'Video' : 'Foto' }}
                        </span>
                    </td>

                    <td class="px-4 py-3">
                        <button type="button" @click="toggleActive(item)"
                                :title="`Klik untuk ${item.is_active ? 'sembunyikan' : 'tampilkan'}`"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium transition cursor-pointer hover:scale-105 active:scale-95"
                                :class="statusBadge(item.is_active)">
                            <span class="w-1.5 h-1.5 rounded-full"
                                  :class="item.is_active ? 'bg-green-500' : 'bg-yellow-500'"></span>
                            {{ statusLabel(item.is_active) }}
                        </button>
                    </td>

                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400 text-xs">
                        {{ formatDate(item.created_at) }}
                    </td>

                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <button type="button" @click="toggleFeatured(item)"
                                    :title="item.is_featured ? 'Batalkan utama' : 'Jadikan utama'"
                                    class="cursor-pointer p-2 rounded-lg transition"
                                    :class="item.is_featured
                                        ? 'text-yellow-500 hover:bg-yellow-50 dark:hover:bg-yellow-900/20'
                                        : 'text-gray-400 hover:text-yellow-500 hover:bg-yellow-50 dark:hover:bg-yellow-900/20'">
                                <Star class="w-4 h-4" :class="{ 'fill-yellow-500': item.is_featured }" />
                            </button>

                            <!-- <button type="button" @click="toggleActive(item)"
                                    :title="item.is_active ? 'Sembunyikan' : 'Tampilkan'"
                                    class="p-2 rounded-lg transition"
                                    :class="item.is_active
                                        ? 'text-green-600 hover:bg-green-50 dark:hover:bg-green-900/20'
                                        : 'text-gray-400 hover:text-green-600 hover:bg-green-50 dark:hover:bg-green-900/20'">
                                <component :is="item.is_active ? Eye : EyeOff" class="w-4 h-4" />
                            </button> -->

                            <Link :href="`/admin/galeri/${item.id}/edit`"
                                  class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                                  title="Edit">
                                <Pen class="w-4 h-4" />
                            </Link>

                            <button @click="deleteItem(item.id, item.judul)"
                                    class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition cursor-pointer"
                                    title="Hapus">
                                <Trash class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>

                <tr v-if="!localItems.length">
                    <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                        <Images class="w-12 h-12 mx-auto mb-3 opacity-30" />
                        <p class="font-medium text-base text-gray-700 dark:text-gray-300">
                            {{ hasActiveFilters() ? 'Tidak ada media yang cocok' : 'Belum ada media' }}
                        </p>
                        <p class="text-sm mt-1">
                            {{ hasActiveFilters() ? 'Coba ubah atau hapus filter.' : 'Klik "Add Media" untuk memulai.' }}
                        </p>
                        <button v-if="hasActiveFilters()" type="button" @click="clearAllFilters"
                                class="mt-3 px-4 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50 rounded-lg transition">
                            Reset Filter
                        </button>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div v-if="items.links && items.total > 0" class="flex items-center justify-between mt-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ items.from }} - {{ items.to }} of {{ items.total }}
            </p>
            <div class="flex gap-1">
                <Link v-for="link in items.links" :key="link.label"
                      :href="link.url || '#'"
                      :class="[
                          'px-3 py-1 text-sm rounded-lg transition',
                          link.active ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700',
                          !link.url ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''
                      ]"
                      v-html="link.label"
                      preserve-scroll />
            </div>
        </div>
    </div>
</template>