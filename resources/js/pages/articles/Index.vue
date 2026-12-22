<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Pen, Trash, Plus, Search, X, FileText, Eye, Star,
    Calendar, User as UserIcon, ImageOff, Tag as TagIcon,
} from '@lucide/vue';
import { ref, watch } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { index } from '@/routes/articles';
import { usePermission } from '@/composables/usePermission';

const { can } = usePermission();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Articles', href: index() },
        ],
    },
});

// ============ Types ============
interface ArticleItem {
    id: number;
    title: string;
    slug: string;
    thumbnail: string | null;
    thumbnail_url: string | null;      // ⬅️ TAMBAH
    og_image_url: string | null;       // ⬅️ TAMBAH
    status: 'draft' | 'published';
    is_featured: boolean;
    views: number;
    published_at: string | null;
    created_at: string;
    user: { id: number; name: string } | null;
    category: { id: number; name: string } | null;
    tags: Array<{ id: number; name: string; slug: string }>;
}

const props = defineProps<{
    articles: {
        data: ArticleItem[];
        links: Array<{
            url: string | null;
            label: string;
            active: boolean;
        }>;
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
        category_id?: number | null;
    };
    categories: Array<{ id: number; name: string }>;
}>();

// ============ Composables ============
const { confirmDelete, confirmAction } = useSweetAlert();

// ============ State ============
const search = ref(props.filters.search ?? '');
const status = ref(props.filters.status ?? '');
const categoryId = ref<number | null>(props.filters.category_id ?? null);

// ============ Helpers ============
const formatDate = (date: string | null) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
};

const statusBadge = (status: ArticleItem['status']) => {
    return {
        published: 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300',
        draft:     'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300',
    }[status] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300';
};

const statusLabel = (status: ArticleItem['status']) => {
    return status === 'published' ? 'Published' : 'Draft';
};

// ============ Apply Filters ============
const performSearch = () => {
    router.get(
        index().url,
        {
            search: search.value || undefined,
            status: status.value || undefined,
            category_id: categoryId.value || undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
};

// Debounce khusus search (biar tidak request setiap ketikan)
let searchTimeout: ReturnType<typeof setTimeout> | null = null;
watch(search, () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        performSearch();
    }, 300);
});

// Status & Category langsung apply
watch([status, categoryId], () => {
    performSearch();
});

const clearSearch = () => {
    search.value = '';
};

const hasActiveFilters = () =>
    !!search.value || !!status.value || !!categoryId.value;

const clearAllFilters = () => {
    search.value = '';
    status.value = '';
    categoryId.value = null;
};

// ============ Delete ============
const deleteArticle = (id: number, title: string) => {
    confirmDelete(title, () => {
        router.delete(`/admin/articles/${id}`, {
            preserveScroll: true,
        });
    });
};

// ============ Toggle Featured ============
const toggleFeatured = (article: ArticleItem) => {
    router.patch(
        `/admin/articles/${article.id}/toggle-featured`,
        {},
        { preserveScroll: true },
    );
};
// ============ Toggle Status ============
const toggleStatus = (article: ArticleItem) => {
    const newStatus = article.status === 'published' ? 'draft' : 'published';
    const actionText = newStatus === 'published' ? 'publish' : 'kembalikan ke draft';

    confirmAction(
        'Ubah Status',
        `Yakin ingin ${actionText} artikel "${article.title}"?`,
        () => {
            router.patch(
                `/admin/articles/${article.id}/toggle-status`,
                {},
                { preserveScroll: true },
            );
        },
    );
};
</script>

<template>
    <Head title="Articles" />

    <div class="p-6">
        <!-- Baris 1: Judul -->
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Articles Management
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage all articles in your application
            </p>
        </div>

        <!-- Baris 2: Tombol Add (kiri) + Status + Category + Search (kanan) -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-6">
            <!-- Tombol Add di kiri -->
            <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                <Link
                    v-if="can('article.create')"
                    href="/admin/articles/create"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition whitespace-nowrap w-full lg:w-auto shrink-0"
                >
                    <Plus class="w-4 h-4" />
                    Add Article
                </Link>
            </div>
            
            

            <!-- Filter Group: Status + Category + Search (kanan) -->
            <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                <!-- Status -->
                <select
                    v-model="status"
                    class="w-full sm:w-40 py-2 px-3 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                >
                    <option value="">Semua Status</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                </select>

                <!-- Category -->
                <select
                    v-model="categoryId"
                    class="w-full sm:w-44 py-2 px-3 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                >
                    <option :value="null">Semua Kategori</option>
                    <option v-for="c in categories" :key="c.id" :value="c.id">
                        {{ c.name }}
                    </option>
                </select>

                <!-- Search -->
                <div class="relative w-full sm:w-64">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search articles..."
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

        <!-- Baris 3: Reset Filter (hanya tampil kalau ada filter aktif) -->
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
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Article</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Category</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Tags</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Status</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Stats</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Created</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr
                    v-for="article in articles.data"
                    :key="article.id"
                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                >
                    <!-- Article: thumbnail + title + author -->
                    <td class="px-4 py-3 min-w-[280px]">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700 shrink-0 flex items-center justify-center">
                                 <img
                                    v-if="article.thumbnail_url"
                                    :src="article.thumbnail_url"
                                    :alt="article.title"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                />
                                <ImageOff v-else class="w-5 h-5 text-gray-400" />
                            </div>

                            <div class="flex flex-col min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-gray-900 dark:text-white font-medium truncate max-w-[200px]">
                                        {{ article.title }}
                                    </span>
                                    <Star
                                        v-if="article.is_featured"
                                        class="w-3.5 h-3.5 text-yellow-500 fill-yellow-500 shrink-0"
                                        title="Featured"
                                    />
                                </div>
                                <div class="flex items-center gap-1 text-xs text-gray-400 dark:text-gray-500">
                                    <UserIcon class="w-3 h-3" />
                                    <span>{{ article.user?.name ?? 'Unknown' }}</span>
                                </div>
                            </div>
                        </div>
                    </td>

                    <!-- Category -->
                    <td class="px-4 py-3">
                        <span
                            v-if="article.category"
                            class="inline-block px-2 py-1 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300"
                        >
                            {{ article.category.name }}
                        </span>
                        <span v-else class="text-xs text-gray-400 dark:text-gray-500">—</span>
                    </td>

                    <!-- Tags -->
                    <td class="px-4 py-3 min-w-[160px]">
                        <div v-if="article.tags.length" class="flex flex-wrap gap-1">
                            <span
                                v-for="tag in article.tags.slice(0, 2)"
                                :key="tag.id"
                                class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300"
                            >
                                <TagIcon class="w-2.5 h-2.5" />
                                {{ tag.name }}
                            </span>
                            <span
                                v-if="article.tags.length > 2"
                                class="inline-block px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400"
                                :title="article.tags.slice(2).map(t => t.name).join(', ')"
                            >
                                +{{ article.tags.length - 2 }}
                            </span>
                        </div>
                        <span v-else class="text-xs text-gray-400 dark:text-gray-500">—</span>
                    </td>

                    <!-- Status (klik untuk toggle) -->
                    <td class="px-4 py-3">
                        <button
                            type="button"
                            @click="toggleStatus(article)"
                            :title="`Klik untuk ubah ke ${article.status === 'published' ? 'draft' : 'published'}`"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium transition cursor-pointer hover:scale-105 active:scale-95"
                            :class="statusBadge(article.status)"
                        >
                            <span
                                class="w-1.5 h-1.5 rounded-full"
                                :class="article.status === 'published' ? 'bg-green-500' : 'bg-yellow-500'"
                            ></span>
                            {{ statusLabel(article.status) }}
                        </button>
                    </td>

                    <!-- Stats -->
                    <td class="px-4 py-3">
                        <div class="flex flex-col gap-1 text-xs">
                            <div class="flex items-center gap-1 text-gray-600 dark:text-gray-400">
                                <Eye class="w-3 h-3" />
                                <span>{{ article.views.toLocaleString('id-ID') }}</span>
                            </div>
                            <div
                                v-if="article.published_at"
                                class="flex items-center gap-1 text-gray-500 dark:text-gray-500"
                            >
                                <Calendar class="w-3 h-3" />
                                <span>{{ formatDate(article.published_at) }}</span>
                            </div>
                        </div>
                    </td>

                    <!-- Created -->
                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400 text-xs">
                        {{ formatDate(article.created_at) }}
                    </td>

                    <!-- Actions -->
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <!-- Toggle Featured -->
                            <button
                                type="button"
                                @click="toggleFeatured(article)"
                                :title="article.is_featured ? 'Unfeature' : 'Feature'"
                                class="p-2 rounded-lg transition"
                                :class="[
                                    article.is_featured
                                        ? 'text-yellow-500 hover:bg-yellow-50 dark:hover:bg-yellow-900/20'
                                        : 'text-gray-400 hover:text-yellow-500 hover:bg-yellow-50 dark:hover:bg-yellow-900/20'
                                ]"
                            >
                                <Star class="w-4 h-4" :class="{ 'fill-yellow-500': article.is_featured }" />
                            </button>

                            <!-- Edit -->
                            <Link
                                :href="`/admin/articles/${article.id}/edit`"
                                class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                                title="Edit"
                            >
                                <Pen class="w-4 h-4" />
                            </Link>

                            <!-- Delete -->
                            <button
                                @click="deleteArticle(article.id, article.title)"
                                class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition cursor-pointer"
                                title="Hapus"
                            >
                                <Trash class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Empty state -->
                <tr v-if="!articles.data.length">
                    <td colspan="7" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                        <FileText class="w-12 h-12 mx-auto mb-3 opacity-30" />
                        <p class="font-medium text-base text-gray-700 dark:text-gray-300">
                            {{ hasActiveFilters() ? 'Tidak ada artikel yang cocok' : 'Belum ada artikel' }}
                        </p>
                        <p class="text-sm mt-1">
                            {{ hasActiveFilters()
                                ? 'Coba ubah atau hapus filter.'
                                : 'Klik "Add Article" untuk memulai.' }}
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
        <div v-if="articles.links && articles.total > 0" class="flex items-center justify-between mt-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ articles.from }} - {{ articles.to }} of {{ articles.total }}
            </p>
            <div class="flex gap-1">
                <Link
                    v-for="link in articles.links"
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