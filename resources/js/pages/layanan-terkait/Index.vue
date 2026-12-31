<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Pen, Trash, Plus, Search, X, Layers, Eye, EyeOff,
    ArrowUp, ArrowDown, Link as LinkIcon,
} from '@lucide/vue';
import { ref, watch, computed } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { usePermission } from '@/composables/usePermission';

const { can } = usePermission();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Layanan Terkait', href: '/admin/layanan-terkait' },
        ],
    },
});

// ============ Types ============
interface LayananItem {
    id: number;
    judul: string;
    deskripsi: string | null;
    ikon: string;
    gambar_url: string | null;
    url: string | null;
    urutan: number;
    nomor: string;
    is_active: boolean;
    created_at: string;
}

const props = defineProps<{
    items: {
        data: LayananItem[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
        from: number;
        to: number;
        total: number;
        current_page: number;
        last_page: number;
        per_page: number;
        first_page_url: string;
        last_page_url: string;
        next_page_url: string | null;
        prev_page_url: string | null;
        path: string;
    };
    filters: {
        search?: string;
        status?: string;
    };
}>();

// ============ Composables ============
const { confirmDelete, confirmAction } = useSweetAlert();

// ============ Local copy (optimistic UI) ============
const localItems = ref<LayananItem[]>([...props.items.data]);

watch(
    () => props.items.data,
    (val) => { localItems.value = [...val]; },
    { deep: true },
);

// ============ State filter ============
const search = ref(props.filters.search ?? '');
const status = ref(props.filters.status ?? '');

// ============ Helpers ============
const formatDate = (date: string | null) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};

const statusBadge = (isActive: boolean) =>
    isActive
        ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300'
        : 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300';

const statusLabel = (isActive: boolean) => (isActive ? 'Aktif' : 'Nonaktif');

const nomorOf = (item: LayananItem) =>
    String(item.urutan ?? 0).padStart(2, '0');

// ============ Filter ============
const performSearch = () => {
    router.get(
        '/admin/layanan-terkait',
        {
            search: search.value || undefined,
            status: status.value || undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
};

let searchTimeout: ReturnType<typeof setTimeout> | null = null;
watch(search, () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(performSearch, 300);
});

watch(status, performSearch);

const clearSearch = () => { search.value = ''; };

const hasActiveFilters = () => !!search.value || !!status.value;

const clearAllFilters = () => {
    search.value = '';
    status.value = '';
};

// ============ Reorder (optimistic swap) ============
const reordering = ref<number | null>(null);

const move = (index: number, direction: -1 | 1) => {
    const target = index + direction;
    if (target < 0 || target >= localItems.value.length) return;

    const current = localItems.value[index];

    // 1) Tukar di UI dulu → langsung terlihat
    const arr = [...localItems.value];
    [arr[index], arr[target]] = [arr[target], arr[index]];
    localItems.value = arr;

    reordering.value = current.id;

    // 2) Kirim ke backend: id + arah
    router.patch(
        '/admin/layanan-terkait/reorder',
        { id: current.id, direction: direction === -1 ? 'up' : 'down' },
        {
            preserveScroll: true,
            preserveState: true,
            only: [],
            onSuccess: () => {
                reordering.value = null;
            },
            onError: () => {
                // Rollback kalau gagal
                const revert = [...localItems.value];
                [revert[index], revert[target]] = [revert[target], revert[index]];
                localItems.value = revert;
                reordering.value = null;
            },
        },
    );
};

// ============ Delete ============
const deleteItem = (id: number, judul: string) => {
    confirmDelete(judul, () => {
        router.delete(`/admin/layanan-terkait/${id}`, {
            preserveScroll: true,
            onSuccess: () => {
                localItems.value = localItems.value.filter((i) => i.id !== id);
            },
        });
    });
};

// ============ Toggle Active ============
const toggleActive = (item: LayananItem) => {
    const newState = !item.is_active;
    const actionText = newState ? 'tampilkan' : 'sembunyikan';

    confirmAction(
        'Ubah Status',
        `Yakin ingin ${actionText} layanan "${item.judul}"?`,
        () => {
            const prev = item.is_active;
            item.is_active = newState; // optimistic

            router.patch(
                `/admin/layanan-terkait/${item.id}/toggle-active`,
                {},
                {
                    preserveScroll: true,
                    preserveState: true,
                    onError: () => { item.is_active = prev; },
                },
            );
        },
    );
};

// ============ Computed ============
const totalShown = computed(() => localItems.value.length);
</script>

<template>
    <Head title="Layanan Terkait" />

    <div class="p-6">
        <!-- Baris 1: Judul -->
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Layanan Terkait
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Kelola kartu layanan di section "Ekosistem Digital"
            </p>
        </div>

        <!-- Baris 2: Tombol Add (kiri) + Status + Search (kanan) -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-6">
            <!-- Tombol Add di kiri -->
            <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                <Link
                    v-if="can('layanan-terkait.create')"
                    href="/admin/layanan-terkait/create"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition whitespace-nowrap w-full lg:w-auto shrink-0"
                >
                    <Plus class="w-4 h-4" />
                    Add Layanan
                </Link>
            </div>

            <!-- Filter Group: Status + Search (kanan) -->
            <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                <!-- Status -->
                <select
                    v-model="status"
                    class="w-full sm:w-40 py-2 px-3 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                >
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>

                <!-- Search -->
                <div class="relative w-full sm:w-64">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari layanan..."
                        class="w-full pl-10 pr-10 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    />
                    <button
                        v-if="search"
                        @click="clearSearch"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition"
                    >
                        <X class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </div>

        <!-- Baris 3: Reset Filter -->
        <div v-if="hasActiveFilters()" class="mb-4">
            <button
                type="button"
                @click="clearAllFilters"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition"
            >
                <X class="w-3.5 h-3.5" />
                Reset semua filter
            </button>
        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 w-20">Urutan</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Layanan</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">URL</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Status</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Created</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr
                    v-for="(item, index) in localItems"
                    :key="item.id"
                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                >
                    <!-- Urutan: nomor + tombol naik/turun -->
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1.5">
                            <div class="flex flex-col">
                                <button
                                    type="button"
                                    :disabled="index === 0 || reordering === item.id"
                                    @click="move(index, -1)"
                                    class="cursor-pointer p-0.5 rounded text-gray-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 disabled:opacity-30 disabled:cursor-not-allowed transition"
                                    title="Naik"
                                >
                                    <ArrowUp class="w-3.5 h-3.5" />
                                </button>
                                <button
                                    type="button"
                                    :disabled="index === localItems.length - 1 || reordering === item.id"
                                    @click="move(index, 1)"
                                    class="cursor-pointer p-0.5 rounded text-gray-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 disabled:opacity-30 disabled:cursor-not-allowed transition"
                                    title="Turun"
                                >
                                    <ArrowDown class="w-3.5 h-3.5" />
                                </button>
                            </div>
                            <span class="text-xs font-black text-gray-300 dark:text-gray-600">
                                {{ nomorOf(item) }}
                            </span>
                        </div>
                    </td>

                    <!-- Layanan: ikon/gambar + judul + deskripsi -->
                    <td class="px-4 py-3 min-w-[280px]">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300 flex items-center justify-center text-lg shrink-0 overflow-hidden">
                                <img
                                    v-if="item.gambar_url"
                                    :src="item.gambar_url"
                                    :alt="item.judul"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                />
                                <i v-else :class="item.ikon || 'fa-solid fa-layer-group'"></i>
                            </div>

                            <div class="flex flex-col min-w-0">
                                <span class="text-gray-900 dark:text-white font-medium truncate max-w-[260px]">
                                    {{ item.judul }}
                                </span>
                                <span class="text-xs text-gray-400 dark:text-gray-500 truncate max-w-[260px]">
                                    {{ item.deskripsi || '—' }}
                                </span>
                            </div>
                        </div>
                    </td>

                    <!-- URL -->
                    <td class="px-4 py-3 min-w-[180px]">
                        <a
                            v-if="item.url"
                            :href="item.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 text-xs text-blue-600 dark:text-blue-400 hover:underline max-w-[200px] truncate"
                            :title="item.url"
                        >
                            <LinkIcon class="w-3 h-3 shrink-0" />
                            <span class="truncate">{{ item.url }}</span>
                        </a>
                        <span v-else class="text-xs text-gray-400 dark:text-gray-500">—</span>
                    </td>

                    <!-- Status (klik untuk toggle) -->
                    <td class="px-4 py-3">
                        <button
                            type="button"
                            @click="toggleActive(item)"
                            :title="`Klik untuk ${item.is_active ? 'sembunyikan' : 'tampilkan'}`"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium transition cursor-pointer hover:scale-105 active:scale-95"
                            :class="statusBadge(item.is_active)"
                        >
                            <span
                                class="w-1.5 h-1.5 rounded-full"
                                :class="item.is_active ? 'bg-green-500' : 'bg-yellow-500'"
                            ></span>
                            {{ statusLabel(item.is_active) }}
                        </button>
                    </td>

                    <!-- Created -->
                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400 text-xs">
                        {{ formatDate(item.created_at) }}
                    </td>

                    <!-- Actions -->
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <!-- Toggle Active (ikon mata) -->
                            <!-- <button
                                type="button"
                                @click="toggleActive(item)"
                                :title="item.is_active ? 'Sembunyikan' : 'Tampilkan'"
                                class="p-2 rounded-lg transition"
                                :class="[
                                    item.is_active
                                        ? 'text-green-600 hover:bg-green-50 dark:hover:bg-green-900/20'
                                        : 'text-gray-400 hover:text-green-600 hover:bg-green-50 dark:hover:bg-green-900/20'
                                ]"
                            >
                                <component :is="item.is_active ? Eye : EyeOff" class="w-4 h-4" />
                            </button> -->

                            <!-- Edit -->
                            <Link
                                :href="`/admin/layanan-terkait/${item.id}/edit`"
                                class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                                title="Edit"
                            >
                                <Pen class="w-4 h-4" />
                            </Link>

                            <!-- Delete -->
                            <button
                                @click="deleteItem(item.id, item.judul)"
                                class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition cursor-pointer"
                                title="Hapus"
                            >
                                <Trash class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Empty state -->
                <tr v-if="!localItems.length">
                    <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                        <Layers class="w-12 h-12 mx-auto mb-3 opacity-30" />
                        <p class="font-medium text-base text-gray-700 dark:text-gray-300">
                            {{ hasActiveFilters() ? 'Tidak ada layanan yang cocok' : 'Belum ada layanan' }}
                        </p>
                        <p class="text-sm mt-1">
                            {{ hasActiveFilters()
                                ? 'Coba ubah atau hapus filter.'
                                : 'Klik "Add Layanan" untuk memulai.' }}
                        </p>
                        <button
                            v-if="hasActiveFilters()"
                            type="button"
                            @click="clearAllFilters"
                            class="mt-3 px-4 py-1.5 text-xs font-medium text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                        >
                            Reset Filter
                        </button>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="items.links && items.total > 0" class="flex items-center justify-between mt-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ items.from }} - {{ items.to }} of {{ items.total }}
                <span v-if="totalShown !== items.to - items.from + 1" class="text-xs">
                    ({{ totalShown }} ditampilkan)
                </span>
            </p>
            <div class="flex gap-1">
                <Link
                    v-for="link in items.links"
                    :key="link.label"
                    :href="link.url || '#'"
                    :class="[
                        'px-3 py-1 text-sm rounded-lg transition',
                        link.active
                            ? 'bg-blue-600 text-white'
                            : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700',
                        !link.url ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''
                    ]"
                    v-html="link.label"
                    preserve-scroll
                />
            </div>
        </div>
    </div>
</template>

<style scoped>
</style>