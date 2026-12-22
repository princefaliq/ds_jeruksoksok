<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pen, Trash, Plus, FolderTree, Folder, CornerDownRight, Search, X } from '@lucide/vue';
import { ref, watch } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { index } from '@/routes/categories';
import { usePermission } from '@/composables/usePermission';

const { can } = usePermission();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Categories',
                href: index(),
            },
        ],
    },
});

interface CategoryItem {
    id: number;
    name: string;
    slug: string;
    parent_id: number | null;
    parent: { id: number; name: string } | null;
    articles_count: number;
    created_at: string;
}

const props = defineProps<{
    categories: {
        data: CategoryItem[];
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
        '/admin/categories',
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

// ==== Delete dengan SweetAlert ====
const deleteCategory = (id: number, name: string) => {
    confirmDelete(name, () => {
        router.delete(`/admin/categories/${id}`, {
            preserveScroll: true,
        });
    });
};
</script>

<template>
    <Head title="Categories" />

    <div class="p-6">
        <!-- Baris 1: Judul -->
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Categories Management
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage all categories in your application
            </p>
        </div>

        <!-- Baris 2: Tombol Add (kiri) + Search (kanan), sejajar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div class="relative w-full sm:w-64">
                <!-- Tombol Add di kiri -->
                <Link
                    v-if="can('category.create')"
                    href="/admin/categories/create"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition whitespace-nowrap w-full sm:w-auto"
                >
                    <Plus class="w-4 h-4" />
                    Add Category
                </Link>
            </div>
            

            <!-- Search di kanan -->
            <div class="relative w-full sm:w-64">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search categories..."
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

        <!-- Tabel dengan Actions -->
        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Name</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Slug</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Parent</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Articles</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Created</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr
                    v-for="category in categories.data"
                    :key="category.id"
                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                >
                    <!-- Name + icon -->
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-purple-500 flex items-center justify-center text-white">
                                <FolderTree class="w-4 h-4" />
                            </div>
                            <div class="flex flex-col">
                                <span class="text-gray-900 dark:text-white font-medium">
                                    {{ category.name }}
                                </span>
                            </div>
                        </div>
                    </td>

                    <!-- Slug -->
                    <td class="px-4 py-3">
                        <code class="text-xs px-2 py-1 rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                            /{{ category.slug }}
                        </code>
                    </td>

                    <!-- Parent -->
                    <td class="px-4 py-3">
                        <div v-if="category.parent" class="flex items-center gap-1.5 text-gray-700 dark:text-gray-300">
                            <CornerDownRight class="w-3.5 h-3.5 text-gray-400" />
                            <span class="text-sm">{{ category.parent.name }}</span>
                        </div>
                        <span v-else class="inline-flex items-center gap-1 text-xs text-gray-400 dark:text-gray-500">
                            <Folder class="w-3.5 h-3.5" />
                            —
                        </span>
                    </td>

                    <!-- Articles count -->
                    <td class="px-4 py-3">
                        <span class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                            {{ category.articles_count ?? 0 }} artikel
                        </span>
                    </td>

                    <!-- Created -->
                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400">
                        {{ formatDate(category.created_at) }}
                    </td>

                    <!-- Actions -->
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <Link
                                :href="`/admin/categories/${category.id}/edit`"
                                class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                            >
                                <Pen class="w-4 h-4" />
                            </Link>

                            <button
                                @click="deleteCategory(category.id, category.name)"
                                class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition cursor-pointer"
                            >
                                <Trash class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Empty state -->
                <tr v-if="!categories.data.length">
                    <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                        <p class="text-sm">
                            {{ search ? `No categories found for "${search}".` : 'Belum ada kategori. Klik "Add Category" untuk memulai.' }}
                        </p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="categories.links && categories.data.length > 0" class="flex items-center justify-between mt-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ categories.from }} - {{ categories.to }} of {{ categories.total }}
            </p>
            <div class="flex gap-1">
                <Link
                    v-for="link in categories.links"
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