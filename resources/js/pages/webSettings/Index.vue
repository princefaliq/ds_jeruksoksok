<!-- resources/js/pages/Admin/Settings/Index.vue -->
<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Pen, Trash, Plus, Settings as SettingsIcon, Eye, EyeOff,
    Globe, Phone, Share2, Clock, Search as SearchIcon, X,
} from '@lucide/vue';
import { ref, computed, watch } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { usePermission } from '@/composables/usePermission';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Settings', href: '/admin/settings' },
        ],
    },
});

// ============ Types ============
interface SettingItem {
    id: number;
    group: string;
    key: string;
    value: string | null;
    type: string;
    label: string;
    description: string | null;
    default: string | null;
    is_public: boolean;
    sort_order: number;
    updated_at: string | null;
}

const props = defineProps<{
    settings: SettingItem[];
    filters: {
        group?: string | null;
    };
    groups: Record<string, string>;
    canCreate: boolean;   // ⬅️ TAMBAH
}>();

// ============ Composables ============
const { confirmDelete } = useSweetAlert();
const { can } = usePermission();

// ============ State ============
const activeGroup = ref<string>(props.filters.group ?? '');

// ============ Computed ============
const filteredSettings = computed(() => {
    if (!activeGroup.value) return props.settings;
    return props.settings.filter((s) => s.group === activeGroup.value);
});

// Group settings by group (untuk tampilan tanpa filter)
const groupedSettings = computed(() => {
    const groups: Record<string, SettingItem[]> = {};
    props.settings.forEach((s) => {
        if (!groups[s.group]) groups[s.group] = [];
        groups[s.group].push(s);
    });
    return groups;
});

// ============ Helpers ============
const groupIcon = (group: string) => {
    return {
        general: SettingsIcon,
        contact: Phone,
        social: Share2,
        work_hours: Clock,
        seo: Globe,
    }[group] ?? SettingsIcon;
};

const groupLabel = (group: string) => props.groups[group] ?? group;

const formatDate = (date: string | null) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const truncate = (value: string | null, length = 60) => {
    if (!value) return '—';
    return value.length > length ? value.slice(0, length) + '…' : value;
};

const typeBadge = (type: string) => {
    const map: Record<string, string> = {
        text:     'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300',
        textarea: 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300',
        email:    'bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300',
        url:      'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300',
        number:   'bg-orange-100 dark:bg-orange-900/30 text-orange-800 dark:text-orange-300',
        time:     'bg-cyan-100 dark:bg-cyan-900/30 text-cyan-800 dark:text-cyan-300',
        image:    'bg-pink-100 dark:bg-pink-900/30 text-pink-800 dark:text-pink-300',
        video:    'bg-rose-100 dark:bg-rose-900/30 text-rose-800 dark:text-rose-300',  // ← TAMBAH
        boolean:  'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300',
        json:     'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300',
    };
    return map[type] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300';
};

// ============ Filter ============
const selectGroup = (group: string) => {
    activeGroup.value = group;
    router.get(
        '/admin/settings',
        { group: group || undefined },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

const clearFilter = () => {
    activeGroup.value = '';
    router.get('/admin/settings', {}, { preserveState: true, replace: true });
};

// ============ Delete ============
const deleteSetting = (id: number, label: string) => {
    confirmDelete(label, () => {
        router.delete(`/admin/settings/${id}`, { preserveScroll: true });
    });
};
</script>

<template>
    <Head title="Settings" />

    <div class="p-6">
        <!-- Baris 1: Judul -->
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Settings Management
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage all website settings
            </p>
        </div>

        <!-- Baris 2: Tombol Add (kiri) + Filter Group (kanan) -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-6">
            <div class="w-full lg:w-auto shrink-0"> 
                <Link
                    v-if="can('setting.create')"
                    href="/admin/settings/create"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition whitespace-nowrap w-full lg:w-auto shrink-0"
                >
                    <Plus class="w-4 h-4" />
                    Add Setting
                </Link>
            </div>
            <!-- Tab Group -->
            <div class="flex flex-wrap gap-2 lg:ml-auto">
                <button
                    type="button"
                    @click="selectGroup('')"
                    :class="[
                        'px-3 py-1.5 text-xs font-medium rounded-lg transition',
                        !activeGroup
                            ? 'bg-blue-600 text-white'
                            : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'
                    ]"
                >
                    Semua
                </button>
                <button
                    v-for="(label, key) in groups"
                    :key="key"
                    type="button"
                    @click="selectGroup(String(key))"
                    :class="[
                        'px-3 py-1.5 text-xs font-medium rounded-lg transition',
                        activeGroup === key
                            ? 'bg-blue-600 text-white'
                            : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'
                    ]"
                >
                    {{ label }}
                </button>
            </div>
        </div>

        <!-- Reset filter -->
        <div v-if="activeGroup" class="mb-4">
            <button
                type="button"
                @click="clearFilter"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition"
            >
                <X class="w-3.5 h-3.5" />
                Reset filter
            </button>
        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Setting</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Group</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Type</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Value</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Public</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Updated</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr
                    v-for="setting in filteredSettings"
                    :key="setting.id"
                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                >
                    <!-- Setting: label + key + description -->
                    <td class="px-4 py-3 min-w-[260px]">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-gray-100 dark:bg-gray-700 shrink-0 flex items-center justify-center">
                                <component
                                    :is="groupIcon(setting.group)"
                                    class="w-4 h-4 text-gray-500 dark:text-gray-400"
                                />
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-gray-900 dark:text-white font-medium truncate max-w-[220px]">
                                    {{ setting.label }}
                                </span>
                                <code class="text-xs text-gray-400 dark:text-gray-500 font-mono truncate max-w-[220px]">
                                    {{ setting.key }}
                                </code>
                                <span
                                    v-if="setting.description"
                                    class="text-xs text-gray-400 dark:text-gray-500 mt-0.5 truncate max-w-[220px]"
                                >
                                    {{ setting.description }}
                                </span>
                            </div>
                        </div>
                    </td>

                    <!-- Group -->
                    <td class="px-4 py-3">
                        <span class="inline-block px-2 py-1 rounded text-xs font-medium bg-indigo-100 dark:bg-indigo-900/30 text-indigo-800 dark:text-indigo-300">
                            {{ groupLabel(setting.group) }}
                        </span>
                    </td>

                    <!-- Type -->
                    <td class="px-4 py-3">
                        <span
                            class="inline-block px-2 py-1 rounded text-xs font-medium"
                            :class="typeBadge(setting.type)"
                        >
                            {{ setting.type }}
                        </span>
                    </td>

                    <!-- Value -->
                    <td class="px-4 py-3 max-w-[280px]">
                        <div v-if="setting.type === 'image' && setting.value" class="flex items-center gap-2">
                            <img
                                :src="`/storage/${setting.value}`"
                                :alt="setting.label"
                                class="w-10 h-10 object-cover rounded border border-gray-200 dark:border-gray-600"
                            />
                            <span class="text-xs text-gray-400 dark:text-gray-500 truncate">
                                {{ truncate(setting.value, 30) }}
                            </span>
                        </div>
                        <div v-else-if="setting.type === 'video' && setting.value" class="flex items-center gap-2">
                            <div class="relative w-16 h-10 bg-black rounded border border-gray-200 dark:border-gray-600 overflow-hidden shrink-0">
                                <video
                                    :src="`/storage/${setting.value}`"
                                    class="w-full h-full object-cover"
                                    muted
                                    preload="metadata"
                                ></video>
                                <!-- {{-- overlay play icon --}} -->
                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <svg class="w-4 h-4 text-white/90 drop-shadow" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                            </div>
                            <span class="text-xs text-gray-400 dark:text-gray-500 truncate">
                                {{ truncate(setting.value, 30) }}
                            </span>
                        </div>
                        <span
                            v-else-if="setting.type === 'boolean'"
                            :class="[
                                'inline-block px-2 py-0.5 rounded text-xs font-medium',
                                setting.value === '1' || setting.value === 'true'
                                    ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300'
                                    : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400'
                            ]"
                        >
                            {{ setting.value === '1' || setting.value === 'true' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span
                            v-else
                            class="text-gray-600 dark:text-gray-400 text-xs break-all"
                        >
                            {{ truncate(setting.value ?? setting.default, 60) }}
                        </span>
                    </td>

                    <!-- Public -->
                    <td class="px-4 py-3">
                        <span
                            class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium"
                            :class="setting.is_public
                                ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300'
                                : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400'"
                        >
                            <component :is="setting.is_public ? Eye : EyeOff" class="w-3 h-3" />
                            {{ setting.is_public ? 'Public' : 'Private' }}
                        </span>
                    </td>

                    <!-- Updated -->
                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400 text-xs">
                        {{ formatDate(setting.updated_at) }}
                    </td>

                    <!-- Actions -->
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <Link
                                v-if="can('setting.edit')|| can('setting.edit-value')"
                                :href="`/admin/settings/${setting.id}/edit`"
                                class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                                title="Edit"
                            >
                                <Pen class="w-4 h-4" />
                            </Link>
                            <button
                                v-if="can('setting.delete')"
                                @click="deleteSetting(setting.id, setting.label)"
                                class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition cursor-pointer"
                                title="Hapus"
                            >
                                <Trash class="w-4 h-4" />
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Empty state -->
                <tr v-if="!filteredSettings.length">
                    <td colspan="7" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                        <SettingsIcon class="w-12 h-12 mx-auto mb-3 opacity-30" />
                        <p class="font-medium text-base text-gray-700 dark:text-gray-300">
                            {{ activeGroup ? 'Tidak ada setting di group ini' : 'Belum ada setting' }}
                        </p>
                        <p class="text-sm mt-1">
                            Klik "Add Setting" untuk memulai.
                        </p>
                        <button
                            v-if="activeGroup"
                            type="button"
                            @click="clearFilter"
                            class="mt-3 px-4 py-1.5 text-xs font-medium text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                        >
                            Reset Filter
                        </button>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<style scoped>
</style>