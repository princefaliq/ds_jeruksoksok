<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Pen, Trash, Plus, FileText, Link2, Route as RouteIcon,
    Layers, GripVertical, ChevronRight, Search, X,
} from '@lucide/vue';
import { ref, watch } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Menu Items', href: '/admin/menu-items' },
        ],
    },
});

interface MenuItem {
    id: number;
    name: string;
    type: 'page' | 'url' | 'path';
    link: string | null;
    parent_id: number | null;
    order: number;
    depth: number;              // ⭐ dari controller
    created_at: string;
    page?: { id: number; title: string; slug: string } | null;
    parent?: { id: number; name: string } | null;
}

const props = defineProps<{
    menuItems: {
        data: MenuItem[];
        links?: Array<{ url: string | null; label: string; active: boolean }>;
        from?: number;
        to?: number;
        total: number;
        current_page?: number;
        last_page?: number;
        per_page?: number;
    };
    filters?: {
        search?: string;
    };
}>();

const { confirmDelete } = useSweetAlert();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};

// ==== Search ====
const search = ref(props.filters?.search ?? '');
let searchTimeout: ReturnType<typeof setTimeout> | null = null;

const performSearch = () => {
    router.get(
        '/admin/menu-items',
        { search: search.value || undefined },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    );
};

// Debounce agar tidak request setiap ketikan
watch(search, () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        performSearch();
    }, 300);
});

const clearSearch = () => {
    search.value = '';
};

const deleteItem = (id: number, name: string) => {
    confirmDelete(name, () => {
        router.delete(`/admin/menu-items/${id}`, { preserveScroll: true });
    });
};

// ============================================
// Icon & badge per type
// ============================================
const typeIcon = (type: MenuItem['type']) => ({
    page: FileText,
    url:  Link2,
    path: RouteIcon,
}[type] ?? FileText);

const typeBadge = (type: MenuItem['type']) => ({
    page: 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300',
    url:  'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300',
    path: 'bg-amber-100 dark:bg-amber-900/30 text-amber-800 dark:text-amber-300',
}[type] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300');

const typeLabel = (type: MenuItem['type']) => ({
    page: 'Page',
    url:  'URL',
    path: 'Path',
}[type] ?? type);

const targetDisplay = (item: MenuItem) => {
    if (item.type === 'page' && item.page) {
        return '/' + item.page.slug.replace(/^\/+/, '');
    }
    if (item.type === 'path' && item.link) {
        return item.link === '/' ? '/' : '/' + item.link.replace(/^\/+/, '');
    }
    return item.link || '—';
};
</script>

<template>
    <Head title="Menu Items" />

    <div class="p-6">
        <!-- Baris 1: Judul -->
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Menu Items Management
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage all navigation menus in your application
            </p>
        </div>

        <!-- Baris 2: Tombol (kiri) + Search (kanan), sejajar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <!-- Tombol di kiri -->
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <Link
                    href="/admin/menu-items/reorder"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition whitespace-nowrap"
                >
                    <GripVertical class="w-4 h-4" />
                    Reorder
                </Link>

                <Link
                    href="/admin/menu-items/create"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition whitespace-nowrap"
                >
                    <Plus class="w-4 h-4" />
                    Add Menu Item
                </Link>
            </div>

            <!-- Search di kanan -->
            <div class="relative w-full sm:w-64">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search menu items..."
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

        <!-- Table -->
        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Name</th>
                        <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Type</th>
                        <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Target</th>
                        <th class="px-4 py-3 text-gray-700 dark:text-gray-300 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <tr
                        v-for="item in menuItems.data"
                        :key="item.id"
                        class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                    >
                        <!-- Name + hierarchy indentation -->
                        <td class="px-4 py-3">
                            <div
                                class="flex items-center gap-2"
                                :style="{ paddingLeft: `${item.depth * 24}px` }"
                            >
                                <!-- Hierarki: icon indentation -->
                                <div
                                    v-if="item.depth > 0"
                                    class="flex items-center text-gray-400 dark:text-gray-500 shrink-0"
                                >
                                    <ChevronRight class="w-4 h-4" />
                                </div>

                                <!-- Icon box -->
                                <div class="w-8 h-8 rounded-lg bg-blue-500 flex items-center justify-center text-white shrink-0">
                                    <component :is="typeIcon(item.type)" class="w-4 h-4" />
                                </div>

                                <!-- Info -->
                                <div class="flex flex-col min-w-0">
                                    <span class="text-gray-900 dark:text-white font-medium truncate">
                                        {{ item.name }}
                                    </span>
                                    <span
                                        v-if="item.parent"
                                        class="text-xs text-gray-400 dark:text-gray-500 truncate"
                                    >
                                        ↳ child of {{ item.parent.name }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <!-- Type -->
                        <td class="px-4 py-3">
                            <span :class="['inline-block px-2 py-1 rounded text-xs font-medium', typeBadge(item.type)]">
                                {{ typeLabel(item.type) }}
                            </span>
                        </td>

                        <!-- Target -->
                        <td class="px-4 py-3">
                            <code class="text-xs px-2 py-1 rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                {{ targetDisplay(item) }}
                            </code>
                        </td>

                        <!-- Actions -->
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <Link
                                    :href="`/admin/menu-items/${item.id}/edit`"
                                    class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                                >
                                    <Pen class="w-4 h-4" />
                                </Link>

                                <button
                                    @click="deleteItem(item.id, item.name)"
                                    class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition cursor-pointer"
                                >
                                    <Trash class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty state -->
                    <tr v-if="!menuItems.data.length">
                        <td colspan="4" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                            <p class="text-sm">
                                {{ search ? `No menu items found for "${search}".` : 'Belum ada menu item. Klik "Add Menu Item" untuk memulai.' }}
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Counter (karena tidak pakai pagination) -->
        <div v-if="menuItems.total > 0" class="mt-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total {{ menuItems.total }} menu items
                <span v-if="search" class="text-gray-400 dark:text-gray-500">
                    (filtered)
                </span>
            </p>
        </div>
    </div>
</template>