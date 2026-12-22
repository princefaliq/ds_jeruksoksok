<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Search, X, Activity, User as UserIcon, Clock, Database, Eye } from '@lucide/vue';
import { ref, watch } from 'vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Log Aktivitas', href: '/admin/activity-logs' },
        ],
    },
});

// ============ Types ============
interface LogItem {
    id: number;
    log_name: string | null;
    description: string;
    subject_type: string | null;
    causer_type: string | null;
    causer: { id: number; name: string; email: string } | null;
    attribute_changes: {
        old?: Record<string, any>;
        attributes?: Record<string, any>;
    };
    created_at: string;
    // Tambahkan ini:
    ip?: string;
    device?: {
        browser: string;
        platform: string;
        device: string;
        is_mobile: boolean;
        is_robot: boolean;
    } | null;
}

const props = defineProps<{
    logs: any;
    users: any[];
    logNames: string[];
    filters?: {
        search?: string;
        user_id?: number | string;
        log_name?: string;
    };
}>();

// ============ State (Hanya dideklarasikan sekali) ============
const search = ref(props.filters?.search ?? '');
const userId = ref(props.filters?.user_id ?? '');
const logName = ref(props.filters?.log_name ?? '');
const selectedLog = ref<LogItem | null>(null); // Untuk Modal Detail

// ============ Apply Filters ============
const performSearch = () => {
    router.get(
        '/admin/activity-logs',
        {
            search: search.value || undefined,
            user_id: userId.value || undefined,
            log_name: logName.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

let searchTimeout: ReturnType<typeof setTimeout> | null = null;
watch(search, () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => performSearch(), 300);
});

watch([userId, logName], () => performSearch());

const clearSearch = () => { search.value = ''; };
const hasActiveFilters = () => !!search.value || !!userId.value || !!logName.value;
const clearAllFilters = () => {
    search.value = '';
    userId.value = '';
    logName.value = '';
};

// ============ Helpers ============
const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
};

const getActionBadge = (description: string) => {
    const desc = description.toLowerCase();
    if (desc.includes('created')) return 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300';
    if (desc.includes('updated')) return 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300';
    if (desc.includes('deleted')) return 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300';
    return 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
};

const formatSubject = (subject: string | null) => {
    if (!subject) return '-';
    const parts = subject.split('\\');
    return parts[parts.length - 1];
};

// Menampilkan isi properties (data lama & baru)
const renderProperties = (log: LogItem) => {
    const changesData = log.attribute_changes;

    if (!changesData || Object.keys(changesData).length === 0) {
        return [];
    }

    const oldData = changesData.old || {};
    const newData = changesData.attributes || {};

    const allKeys = Array.from(new Set([...Object.keys(oldData), ...Object.keys(newData)]));

    return allKeys.map(key => {
        let oldVal = oldData[key];
        let newVal = newData[key];

        if (typeof oldVal === 'object' && oldVal !== null) oldVal = JSON.stringify(oldVal);
        if (typeof newVal === 'object' && newVal !== null) newVal = JSON.stringify(newVal);

        if (oldVal === undefined || oldVal === null) oldVal = '-';
        if (newVal === undefined || newVal === null) newVal = '-';

        return {
            key: key,
            old: oldVal,
            new: newVal,
        };
    });
};

// Filter hanya data yang benar-benar berubah
const getChanges = (log: LogItem) => {
    const props = renderProperties(log);

    // Tampilkan hanya jika data lama dan baru berbeda
    const changes = props.filter(p => p.old !== p.new);

    // Debugging: Buka Console (F12) untuk melihat isi asli dari database
    if (changes.length === 0) {
        console.log("Isi attribute_changes asli:", log.attribute_changes); // <-- Diperbaiki
    }

    return changes;
};
</script>

<template>
    <Head title="Log Aktivitas" />

    <div class="p-6">
        <!-- Header -->
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Log Aktivitas
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Pantau semua riwayat perubahan data dan aktivitas user di sistem.
            </p>
        </div>

        <!-- Toolbar -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-6">
            <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                <!-- Filter User -->
                <select
                    v-model="userId"
                    class="w-full sm:w-48 py-2 px-3 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                >
                    <option value="">Semua User</option>
                    <option v-for="user in users" :key="user.id" :value="user.id">
                        {{ user.name }}
                    </option>
                </select>

                <!-- Filter Modul -->
                <select
                    v-model="logName"
                    class="w-full sm:w-40 py-2 px-3 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition capitalize"
                >
                    <option value="">Semua Modul</option>
                    <option v-for="name in logNames" :key="name" :value="name">
                        {{ name }}
                    </option>
                </select>
            </div>

            <div class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                <!-- Search -->
                <div class="relative w-full sm:w-64">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari aktivitas..."
                        class="w-full pl-10 pr-10 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                    />
                    <button v-if="search" @click="clearSearch" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                        <X class="w-4 h-4" />
                    </button>
                </div>
            </div>
        </div>

        <!-- Reset Filter -->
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
        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow border border-gray-200 dark:border-gray-700">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 w-40">Waktu</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">User</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Aksi</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300">Target (Modul)</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">IP</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">Perangkat</th>
                    <th class="px-4 py-3 text-gray-700 dark:text-gray-300 text-right">Detail</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr
                    v-for="log in logs.data"
                    :key="log.id"
                    class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                >
                    <!-- Waktu -->
                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400 whitespace-nowrap text-xs">
                        <div class="flex items-center gap-1.5">
                            <Clock class="w-3.5 h-3.5" />
                            {{ formatDate(log.created_at) }}
                        </div>
                    </td>

                    <!-- User / Causer -->
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center shrink-0">
                                <UserIcon class="w-4 h-4 text-gray-500" />
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-gray-900 dark:text-white font-medium truncate max-w-[150px]">
                                    {{ log.causer?.name ?? 'Sistem' }}
                                </span>
                                <span class="text-[11px] text-gray-500 truncate max-w-[150px]">
                                    {{ log.causer?.email ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </td>

                    <!-- Aksi -->
                    <td class="px-4 py-3">
                        <span
                            class="inline-block px-2 py-1 rounded text-xs font-bold capitalize"
                            :class="getActionBadge(log.description)"
                        >
                            {{ log.description }}
                        </span>
                    </td>

                    <!-- Target/Modul -->
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1.5 text-gray-700 dark:text-gray-300 font-medium">
                            <Database class="w-4 h-4 text-gray-400" />
                            {{ formatSubject(log.subject_type) }}
                        </div>
                        <span class="text-[10px] text-gray-500 uppercase tracking-wider">{{ log.log_name }}</span>
                    </td>
                    <!-- Kolom IP -->
                    <td class="px-4 py-3 text-sm font-mono text-slate-600 dark:text-slate-400">
                        {{ log.ip }}
                    </td>

                    <!-- Kolom Perangkat -->
                    <td class="px-4 py-3 text-sm">
                        <div v-if="log.device" class="flex flex-col gap-0.5">
                            <!-- Teks Browser -->
                            <span class="font-medium text-slate-800 dark:text-slate-200">
                                {{ log.device.browser }}
                            </span>
                                                <!-- Teks Platform -->
                                                <span class="text-xs text-slate-500 dark:text-slate-400">
                                {{ log.device.platform }}
                                <template v-if="log.device.device && log.device.device !== 'Desktop'">
                                    · {{ log.device.device }}
                                </template>
                                                    <!-- Badge Mobile dengan Dark Mode -->
                                <span v-if="log.device.is_mobile" class="ml-1 inline-block rounded bg-blue-50 px-1 text-[10px] text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                                    📱 Mobile
                                </span>
                            </span>
                        </div>
                        <span v-else class="text-slate-400 dark:text-slate-500">-</span>
                    </td>
                    <!-- Aksi / Detail -->
                    <td class="px-4 py-3 text-right">
                        <button
                            @click="selectedLog = log"
                            class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 dark:text-blue-400 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 rounded-lg transition"
                        >
                            <Eye class="w-3.5 h-3.5" />
                            Lihat Data
                        </button>
                    </td>
                </tr>

                <!-- Empty state -->
                <tr v-if="!logs.data.length">
                    <td colspan="5" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                        <Activity class="w-12 h-12 mx-auto mb-3 opacity-30" />
                        <p class="font-medium text-base text-gray-700 dark:text-gray-300">
                            Tidak ada log aktivitas ditemukan.
                        </p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="logs.links && logs.total > 0" class="flex items-center justify-between mt-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Menampilkan {{ logs.from }} - {{ logs.to }} dari {{ logs.total }} log
            </p>
            <div class="flex gap-1">
                <a
                    v-for="link in logs.links"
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

        <!-- ===== MODAL DETAIL LOG ===== -->
        <div v-if="selectedLog" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm transition-opacity">
            <div class="bg-white dark:bg-gray-800 w-full max-w-2xl max-h-[90vh] rounded-2xl shadow-2xl flex flex-col overflow-hidden animate-fade-in">

                <!-- Header Modal -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between bg-gray-50 dark:bg-gray-900/50">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Detail Log Aktivitas</h3>
                    <button @click="selectedLog = null" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-full transition">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <!-- Body Modal -->
                <div class="p-6 overflow-y-auto flex-1 space-y-6">

                    <!-- Info Utama -->
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Waktu</p>
                            <p class="font-medium text-gray-900 dark:text-white">{{ formatDate(selectedLog.created_at) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Aksi</p>
                            <span class="inline-block px-2 py-1 rounded text-xs font-bold capitalize mt-1" :class="getActionBadge(selectedLog.description)">
                                {{ selectedLog.description }}
                            </span>
                        </div>
                        <div>
                            <p class="text-gray-500">User</p>
                            <p class="font-medium text-gray-900 dark:text-white">{{ selectedLog.causer?.name ?? 'Sistem' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Target Modul</p>
                            <p class="font-medium text-gray-900 dark:text-white">{{ formatSubject(selectedLog.subject_type) }}</p>
                        </div>
                        <!-- Tambahan: IP -->
                        <div>
                            <p class="text-gray-500 dark:text-gray-400">IP Address</p>
                            <p class="font-mono text-gray-900 dark:text-white">{{ selectedLog.ip ?? '-' }}</p>
                        </div>
                        <!-- Tambahan: Perangkat -->
                        <div>
                            <p class="text-gray-500 dark:text-gray-400">Perangkat</p>
                            <p class="font-medium text-gray-900 dark:text-white">
                                {{ selectedLog.device?.browser ?? '-' }}
                                <span class="text-xs text-gray-500">({{ selectedLog.device?.platform ?? '-' }})</span>
                            </p>
                        </div>
                    </div>

                    <!-- Tabel Perubahan Data -->
                    <div>
                        <h4 class="text-sm font-bold text-gray-800 dark:text-gray-200 mb-2 border-b pb-2">Data yang Diubah:</h4>
                        <div v-if="getChanges(selectedLog).length === 0" class="text-sm text-gray-500 italic">
                            Tidak ada perubahan data spesifik yang tercatat.
                        </div>
                        <div v-else class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th class="px-4 py-2 text-left font-semibold text-gray-600 dark:text-gray-400">Kolom</th>
                                        <th class="px-4 py-2 text-left font-semibold text-gray-600 dark:text-gray-400">Data Lama</th>
                                        <th class="px-4 py-2 text-left font-semibold text-gray-600 dark:text-gray-400">Data Baru</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    <tr v-for="change in getChanges(selectedLog)" :key="change.key">
                                        <td class="px-4 py-2 font-mono text-xs text-blue-600 dark:text-blue-400 bg-gray-50/50 dark:bg-gray-800/50">{{ change.key }}</td>
                                        <td class="px-4 py-2 text-red-500 line-through text-xs truncate max-w-[200px]" :title="JSON.stringify(change.old)">
                                            {{ change.old }}
                                        </td>
                                        <td class="px-4 py-2 text-green-600 dark:text-green-400 text-xs truncate max-w-[200px] font-medium" :title="JSON.stringify(change.new)">
                                            {{ change.new }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50 text-right">
                    <button @click="selectedLog = null" class="px-6 py-2 bg-[#0b2b4b] text-white font-medium rounded-lg hover:bg-gray-800 transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 0.3s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.98); }
    to { opacity: 1; transform: scale(1); }
}
</style>
