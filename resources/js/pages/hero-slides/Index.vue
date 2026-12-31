<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pen, Trash, Plus, Image as ImageIcon, Eye, EyeOff, Search, X } from '@lucide/vue';
import { ref, watch } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { index } from '@/routes/hero-slides';
import { usePermission } from '@/composables/usePermission';

const { can } = usePermission();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Hero Slides',
                href: index(),
            },
        ],
    },
});

interface SlideItem {
    id: number;
    image_path: string;
    image_url: string;
    image_alt: string | null;
    order: number;
    is_active: boolean;
    created_at: string;
}

const props = defineProps<{
    slides: {
        data: SlideItem[];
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
        '/admin/hero-slides',
        { search: search.value || undefined },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        }
    );
};

watch(search, () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        performSearch();
    }, 300);
});

const clearSearch = () => {
    search.value = '';
};

// ==== Delete ====
const deleteSlide = (id: number, name: string) => {
    confirmDelete(name, () => {
        router.delete(`/admin/hero-slides/${id}`, {
            preserveScroll: true,
        });
    });
};
</script>

<template>
    <Head title="Hero Slides" />

    <div class="p-6">
        <!-- Baris 1: Judul -->
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Hero Slides Management
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage hero slider images on the homepage
            </p>
        </div>

        <!-- Baris 2: Tombol Add (kiri) + Search (kanan) -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div class="relative w-full sm:w-64">
                <Link
                    v-if="can('hero-slide.create')"
                    href="/admin/hero-slides/create"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition whitespace-nowrap w-full sm:w-auto"
                >
                    <Plus class="w-4 h-4" />
                    Add Slide
                </Link>
            </div>

            <!-- Search di kanan -->
            <div class="relative w-full sm:w-64">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search slides..."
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

        <!-- Tabel -->
        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Image</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Alt Text</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Order</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Status</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Created</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr
                    v-for="slide in slides.data"
                    :key="slide.id"
                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                >
                    <!-- Image thumbnail -->
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-16 h-10 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700 flex items-center justify-center shrink-0">
                                <img
                                    v-if="slide.image_url"
                                    :src="slide.image_url"
                                    :alt="slide.image_alt ?? 'Slide'"
                                    class="w-full h-full object-cover"
                                />
                                <ImageIcon v-else class="w-5 h-5 text-gray-400" />
                            </div>
                            <span class="text-xs text-gray-400 dark:text-gray-500 truncate max-w-[120px]">
                                {{ slide.image_path.split('/').pop() }}
                            </span>
                        </div>
                    </td>

                    <!-- Alt -->
                    <td class="px-4 py-3 text-gray-900 dark:text-white">
                        {{ slide.image_alt || '-' }}
                    </td>

                    <!-- Order -->
                    <td class="px-4 py-3">
                        <span class="inline-block px-2 py-1 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                            #{{ slide.order }}
                        </span>
                    </td>

                    <!-- Status -->
                    <td class="px-4 py-3">
                        <span
                            :class="[
                                'inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-medium',
                                slide.is_active
                                    ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300'
                                    : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400'
                            ]"
                        >
                            <component :is="slide.is_active ? Eye : EyeOff" class="w-3 h-3" />
                            {{ slide.is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <!-- Created -->
                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400">
                        {{ formatDate(slide.created_at) }}
                    </td>

                    <!-- Actions -->
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <Link
                                :href="`/admin/hero-slides/${slide.id}/edit`"
                                class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                            >
                                <Pen class="w-4 h-4" />
                            </Link>

                            <button
                                @click="deleteSlide(slide.id, slide.image_alt ?? 'Slide #' + slide.id)"
                                class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition cursor-pointer"
                            >
                                <Trash class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Empty state -->
                <tr v-if="!slides.data.length">
                    <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                        <p class="text-sm">
                            {{ search ? `No slides found for "${search}".` : 'Belum ada slide. Klik "Add Slide" untuk memulai.' }}
                        </p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="slides.links && slides.data.length > 0" class="flex items-center justify-between mt-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ slides.from }} - {{ slides.to }} of {{ slides.total }}
            </p>
            <div class="flex gap-1">
                <Link
                    v-for="link in slides.links"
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