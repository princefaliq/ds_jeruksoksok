<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pen, Trash, Plus, Search, X, Building2, ShieldCheck, User as UserIcon } from '@lucide/vue';
import { ref, watch } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { usePermission } from '@/composables/usePermission';
import { index } from '@/routes/users';
import Pagination from '@/components/Pagination.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Users', href: index() },
        ],
    },
});

const props = defineProps<{
    users: {
        data: Array<{
            id: number;
            name: string;
            email: string;
            user_type: 'ppid_pusat' | 'ppid_pelaksana';
            opd_name: string | null;
            roles: Array<{ name: string }>;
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
    filters?: { search?: string; };
}>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric',
    });
};

const { can } = usePermission();
const { confirmDelete } = useSweetAlert();

const search = ref(props.filters?.search ?? '');
let searchTimeout: ReturnType<typeof setTimeout> | null = null;

const performSearch = () => {
    router.get('/admin/users', { search: search.value || undefined }, {
        preserveState: true, preserveScroll: true, replace: true,
    });
};

watch(search, () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => performSearch(), 300);
});

const clearSearch = () => { search.value = ''; };

const deleteUser = (id: number, name: string) => {
    confirmDelete(name, () => {
        router.delete(`/admin/users/${id}`, { preserveScroll: true });
    });
};
</script>

<template>
    <Head title="Users" />

    <div class="p-6">
        <!-- Header -->
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Users Management</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage all users in your application</p>
        </div>

        <!-- Action & Search -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <Link
                href="/admin/users/create"
                class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition whitespace-nowrap w-full sm:w-auto"
            >
                <Plus class="w-4 h-4 mr-1" /> Add User
            </Link>

            <div class="relative w-full sm:w-64">
                <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search users..."
                    class="w-full pl-10 pr-10 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                />
                <button v-if="search" @click="clearSearch" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <X class="w-4 h-4" />
                </button>
            </div>
        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">User</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Tipe</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Instansi</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Roles</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Created</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                    <!-- User Info -->
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-sm font-medium shrink-0">
                                {{ user.name.charAt(0).toUpperCase() }}
                            </div>
                            <div class="flex flex-col">
                                <span class="text-gray-900 dark:text-white font-medium">{{ user.name }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ user.email }}</span>
                            </div>
                        </div>
                    </td>

                    <!-- Tipe User -->
                    <td class="px-4 py-3">
                        <span
                            class="inline-flex items-center gap-1.5 px-2 py-1 rounded text-xs font-medium"
                            :class="user.user_type === 'ppid_pusat' 
                                ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300' 
                                : 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300'"
                        >
                            <component :is="user.user_type === 'ppid_pusat' ? ShieldCheck : UserIcon" class="w-3 h-3" />
                            {{ user.user_type === 'ppid_pusat' ? 'PPID Pusat' : 'PPID Pelaksana' }}
                        </span>
                    </td>

                    <!-- Instansi -->
                    <td class="px-4 py-3">
                        <div v-if="user.opd_name" class="flex items-center gap-1.5 text-gray-600 dark:text-gray-300">
                            <Building2 class="w-3.5 h-3.5" />
                            <span class="truncate max-w-[150px]">{{ user.opd_name }}</span>
                        </div>
                        <span v-else class="text-gray-400 dark:text-gray-500 text-xs italic">—</span>
                    </td>

                    <!-- Roles -->
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1">
                            <span v-for="role in user.roles" :key="role.name" class="inline-block bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 px-2 py-0.5 rounded text-xs">
                                {{ role.name }}
                            </span>
                            <span v-if="!user.roles.length" class="text-gray-400 dark:text-gray-500 text-xs">No roles</span>
                        </div>
                    </td>

                    <!-- Created -->
                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400 text-xs">
                        {{ formatDate(user.created_at) }}
                    </td>

                    <!-- Actions -->
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <Link :href="`/admin/users/${user.id}/edit`" class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition">
                                <Pen class="w-4 h-4" />
                            </Link>
                            <button @click="deleteUser(user.id, user.name)" class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition">
                                <Trash class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Empty -->
                <tr v-if="!users.data.length">
                    <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                        <p class="text-sm">{{ search ? `No users found for "${search}".` : 'Belum ada user.' }}</p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div v-if="users.links && users.data.length > 0" class="flex items-center justify-between mt-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ users.from }} - {{ users.to }} of {{ users.total }}
            </p>
            <div class="flex gap-1">
                <Link
                    v-for="link in users.links"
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