<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pen, Trash, Plus, Search, X } from '@lucide/vue';
import { ref, watch } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { usePermission } from '@/composables/usePermission';
import { index } from '@/routes/permissions';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Permissions',
                href: index(),
            },
        ],
    },
});

// Props dari controller — tanpa group
const props = defineProps<{
    permissions: {
        data: Array<{
            id: number;
            name: string;
            guard_name: string;
            created_at: string;
        }>;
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

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
};

const { can } = usePermission();
const { confirmDelete, success, error } = useSweetAlert();

// === Search ===
const search = ref(props.filters?.search ?? '');
let searchTimeout: ReturnType<typeof setTimeout> | null = null;

const performSearch = () => {
    router.get(
        '/admin/permissions',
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

const deletePermission = (id: number, name: string) => {
    confirmDelete(name, () => {
        router.delete(`/admin/permissions/${id}`, {
            preserveScroll: true,
        });
    });
};
</script>

<template>
    <Head title="Permissions" />

    <div class="p-6">
        <!-- Baris 1: Judul -->
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Permissions Management
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage all permissions in your application
            </p>
        </div>

        <!-- Baris 2: Tombol Add (kiri) + Search (kanan), sejajar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div class="relative w-full sm:w-64">
                <!-- Tombol Add di kiri -->
                <Link
                    v-if="can('permission.create')"
                    href="/admin/permissions/create"
                    class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition whitespace-nowrap w-full sm:w-auto"
                >
                    <Plus class="w-4 h-4 mr-1" />
                    Add Permission
                </Link>
            </div>
            

            <!-- Search di kanan -->
            <div class="relative w-full sm:w-64">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search permissions..."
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

        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Name</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Guard</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Created</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr
                    v-for="permission in permissions.data"
                    :key="permission.id"
                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                >
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-purple-500 flex items-center justify-center text-white text-sm font-medium">
                                {{ permission.name.charAt(0).toUpperCase() }}
                            </div>
                            <span class="text-gray-900 dark:text-white font-medium font-mono">
                                {{ permission.name }}
                            </span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-block bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-2 py-1 rounded text-xs font-mono">
                            {{ permission.guard_name }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400">
                        {{ formatDate(permission.created_at) }}
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <Link
                                :href="`/admin/permissions/${permission.id}/edit`"
                                class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                            >
                                <Pen class="w-4 h-4" />
                            </Link>

                            <button
                                @click="deletePermission(permission.id, permission.name)"
                                class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition cursor-pointer"
                            >
                                <Trash class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>

            <!-- Empty State -->
            <div
                v-if="permissions.data.length === 0"
                class="py-12 text-center"
            >
                <p class="text-gray-500 dark:text-gray-400">
                    {{ search ? `No permissions found for "${search}"` : 'No permissions yet.' }}
                </p>
            </div>
        </div>

        <div v-if="permissions.links && permissions.data.length > 0" class="flex items-center justify-between mt-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ permissions.from }} - {{ permissions.to }} of {{ permissions.total }}
            </p>
            <div class="flex gap-1">
                <Link
                    v-for="link in permissions.links"
                    :key="link.label"
                    :href="link.url || '#'"
                    :class="[
                        'px-3 py-1 text-sm rounded-lg transition',
                        link.active
                            ? 'bg-blue-600 text-white'
                            : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700',
                        !link.url ? 'opacity-50 cursor-not-allowed' : ''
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