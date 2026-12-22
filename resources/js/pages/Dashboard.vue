<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    FileText, CheckCircle, Tag as TagIcon, Users as UsersIcon,
    Plus, TrendingUp, TrendingDown, Eye, Pen, BarChart3, Download, Clock,
    Building2, BookCopy, CheckCircle2, CircleAlert,Inbox, BookType, Loader, XCircle,
} from '@lucide/vue';
import { dashboard } from '@/routes/admin';
import { computed } from 'vue';
import { usePermission } from '@/composables/usePermission';
const { can } = usePermission();
const page = usePage();

const userName = computed(() => {
    const user = (page.props as any).auth?.user;
    return user?.name ?? 'Admin';
});

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});

const props = defineProps<{
    stats: {
        total_documents: number;
        published_documents: number;
        pending_documents: number;
        total_types: number;
        total_users: number;
        doc_trend: number;
        total_views: number;
        total_downloads: number;
        total_requests: number;       // ⬅️ baru
        pending_requests: number;     // ⬅️ baru
        processing_requests: number;  // ⬅️ baru
        completed_requests: number;   // ⬅️ baru
        req_trend: number;            // ⬅️ baru
    };
    documentsPerMonth: Array<{ label: string; count: number }>;
    topTypes: Array<{ name: string; documents_count: number }>;
    topViewedDocuments: Array<{
        id: number;
        title: string;
        slug: string;
        views: number;
        downloads: number;
        author: string;
        opd_name: string;
        created_at: string;
    }>;
    recentDocuments: Array<{
        id: number;
        title: string;
        slug: string;
        is_published: boolean;
        author: string;
        type: string;
        opd_name: string;
        created_at: string;
    }>;
    recentUsers: Array<{
        id: number;
        name: string;
        email: string;
        created_at: string;
    }>;
    ppidBelumDiperbarui: Array<{
        id: number;
        nama: string;
        kategori: string | null;
        skpd_code: string;
        last_update: string;
        sudah_diupdate: boolean;
    }> | null;
    ppidSudahDiperbarui: Array<{
        id: number;
        nama: string;
        kategori: string | null;
        skpd_code: string;
        last_update: string;
        sudah_diupdate: boolean;
    }> | null;
    requestStatusDistribution: Array<{    // ⬅️ baru
        status: string;
        label: string;
        count: number;
        color: string;
    }>;
    recentRequests: Array<{               // ⬅️ baru
        id: number;
        ticket_number: string;
        name: string;
        email: string;
        target_opd_name: string;
        status: string;
        created_at: string;
    }>;
}>();

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'short', year: 'numeric',
    });
};

const formatNumber = (n: number) => new Intl.NumberFormat('id-ID').format(n);

const maxDocCount = (items: Array<{ count: number }>) =>
    Math.max(...items.map((i) => i.count), 1);

const maxTypeCount = (items: Array<{ documents_count: number }>) =>
    Math.max(...items.map((i) => i.documents_count), 1);

const ppidCounts = computed(() => {
    if (!props.ppidBelumDiperbarui || !props.ppidSudahDiperbarui) return null;
    return {
        belum: props.ppidBelumDiperbarui.length,
        sudah: props.ppidSudahDiperbarui.length,
        total: props.ppidBelumDiperbarui.length + props.ppidSudahDiperbarui.length,
    };
});
// Status config untuk badge (reusable)
const requestStatusConfig: Record<string, { label: string; class: string; dot: string }> = {
    pending: {
        label: 'Menunggu',
        class: 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
        dot: 'bg-amber-500',
    },
    processing: {
        label: 'Diproses',
        class: 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
        dot: 'bg-blue-500',
    },
    completed: {
        label: 'Selesai',
        class: 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
        dot: 'bg-green-500',
    },
    rejected: {
        label: 'Ditolak',
        class: 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
        dot: 'bg-red-500',
    },
};

const totalRequestCount = computed(() =>
    props.requestStatusDistribution.reduce((sum, s) => sum + s.count, 0)
);
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-6">
        <!-- ==== Welcome ==== -->
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Selamat datang, {{ userName }} 👋
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Ringkasan data dan aktivitas dokumen PPID
            </p>
        </div>

        <!-- ==== Stat Cards ==== -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-2 lg:grid-cols-5">
            <!-- Total Dokumen -->
            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Total Dokumen</span>
                    <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                        <FileText class="w-4 h-4 text-blue-600 dark:text-blue-400" />
                    </div>
                </div>
                <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ formatNumber(stats.total_documents) }}
                </div>
                <div class="mt-1 text-xs flex items-center gap-1" :class="stats.doc_trend >= 0 ? 'text-green-600' : 'text-red-600'">
                    <TrendingUp v-if="stats.doc_trend >= 0" class="w-3 h-3" />
                    <TrendingDown v-else class="w-3 h-3" />
                    {{ stats.doc_trend >= 0 ? '+' : '' }}{{ stats.doc_trend }}% dari bulan lalu
                </div>
            </div>

            <!-- Published -->
            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Published</span>
                    <div class="w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                        <CheckCircle class="w-4 h-4 text-green-600 dark:text-green-400" />
                    </div>
                </div>
                <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ formatNumber(stats.published_documents) }}
                </div>
                <div class="mt-1 text-xs text-yellow-600 dark:text-yellow-400 flex items-center gap-1">
                    <Clock class="w-3 h-3" />
                    {{ stats.pending_documents }} dokumen pending
                </div>
            </div>

            <!-- Jenis Dokumen -->
            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Jenis Dokumen</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                        <TagIcon class="w-4 h-4 text-emerald-600 dark:text-emerald-400" />
                    </div>
                </div>
                <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ formatNumber(stats.total_types) }}
                </div>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Kategori dokumen
                </div>
            </div>

            <!-- Total Users -->
            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Total Users</span>
                    <div class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                        <UsersIcon class="w-4 h-4 text-purple-600 dark:text-purple-400" />
                    </div>
                </div>
                <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ formatNumber(stats.total_users) }}
                </div>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    User terdaftar
                </div>
            </div>

            <!-- Total Views -->
            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Total Views</span>
                    <div class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center">
                        <BarChart3 class="w-4 h-4 text-orange-600 dark:text-orange-400" />
                    </div>
                </div>
                <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ formatNumber(stats.total_views) }}
                </div>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1">
                    <Download class="w-3 h-3" />
                    {{ formatNumber(stats.total_downloads) }} unduhan
                </div>
            </div>
        </div>
        <!-- ==== Permintaan Informasi (BARU) ==== -->
        <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4" v-if="can('information-request.view')">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                    <Inbox class="w-4 h-4 text-cyan-500" />
                    Permintaan Informasi
                </h3>
                <Link href="/admin/information-requests" class="text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400">
                    Kelola semua →
                </Link>
            </div>

            <!-- Stat Cards Ringkas -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
                <!-- Total -->
                <div class="rounded-lg border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/40 p-3">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Total</span>
                        <Inbox class="w-3.5 h-3.5 text-cyan-600 dark:text-cyan-400" />
                    </div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ formatNumber(stats.total_requests) }}
                    </div>
                    <div class="mt-0.5 text-[11px] flex items-center gap-1"
                         :class="stats.req_trend >= 0 ? 'text-green-600' : 'text-red-600'">
                        <TrendingUp v-if="stats.req_trend >= 0" class="w-3 h-3" />
                        <TrendingDown v-else class="w-3 h-3" />
                        {{ stats.req_trend >= 0 ? '+' : '' }}{{ stats.req_trend }}% bulan ini
                    </div>
                </div>

                <!-- Pending -->
                <div class="rounded-lg border border-amber-100 dark:border-amber-900/40 bg-amber-50/50 dark:bg-amber-900/10 p-3">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-amber-700 dark:text-amber-400">Menunggu</span>
                        <Clock class="w-3.5 h-3.5 text-amber-600 dark:text-amber-400" />
                    </div>
                    <div class="text-2xl font-bold text-amber-700 dark:text-amber-400">
                        {{ formatNumber(stats.pending_requests) }}
                    </div>
                    <div class="mt-0.5 text-[11px] text-amber-600 dark:text-amber-500">
                        Perlu verifikasi
                    </div>
                </div>

                <!-- Processing -->
                <div class="rounded-lg border border-blue-100 dark:border-blue-900/40 bg-blue-50/50 dark:bg-blue-900/10 p-3">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-blue-700 dark:text-blue-400">Diproses</span>
                        <Loader class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div class="text-2xl font-bold text-blue-700 dark:text-blue-400">
                        {{ formatNumber(stats.processing_requests) }}
                    </div>
                    <div class="mt-0.5 text-[11px] text-blue-600 dark:text-blue-500">
                        Sedang ditindaklanjuti
                    </div>
                </div>

                <!-- Completed -->
                <div class="rounded-lg border border-green-100 dark:border-green-900/40 bg-green-50/50 dark:bg-green-900/10 p-3">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-green-700 dark:text-green-400">Selesai</span>
                        <CheckCircle2 class="w-3.5 h-3.5 text-green-600 dark:text-green-400" />
                    </div>
                    <div class="text-2xl font-bold text-green-700 dark:text-green-400">
                        {{ formatNumber(stats.completed_requests) }}
                    </div>
                    <div class="mt-0.5 text-[11px] text-green-600 dark:text-green-500">
                        Telah diselesaikan
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <!-- Distribusi Status (bar horizontal) -->
                <div class="rounded-lg border border-gray-100 dark:border-gray-700 p-3">
                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                        <BarChart3 class="w-3.5 h-3.5 text-gray-500" />
                        Distribusi Status
                    </h4>

                    <div v-if="totalRequestCount > 0" class="space-y-2.5">
                        <div v-for="s in requestStatusDistribution" :key="s.status" class="space-y-1">
                            <div class="flex items-center justify-between text-xs">
                        <span class="inline-flex items-center gap-1.5 text-gray-700 dark:text-gray-300">
                            <span class="w-2 h-2 rounded-full" :style="{ backgroundColor: s.color }"></span>
                            {{ s.label }}
                        </span>
                                <span class="text-gray-500 dark:text-gray-400">
                            {{ s.count }} ({{ totalRequestCount > 0 ? Math.round((s.count / totalRequestCount) * 100) : 0 }}%)
                        </span>
                            </div>
                            <div class="w-full h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                <div
                                    class="h-full rounded-full transition-all"
                                    :style="{
                                width: `${totalRequestCount > 0 ? (s.count / totalRequestCount) * 100 : 0}%`,
                                backgroundColor: s.color,
                            }"
                                ></div>
                            </div>
                        </div>
                    </div>
                    <p v-else class="text-sm text-gray-500 dark:text-gray-400 text-center py-6">
                        Belum ada permintaan masuk.
                    </p>
                </div>

                <!-- 5 Permintaan Terbaru -->
                <div class="rounded-lg border border-gray-100 dark:border-gray-700 p-3">
                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                        <Clock class="w-3.5 h-3.5 text-gray-500" />
                        Permintaan Terbaru
                    </h4>

                    <div v-if="recentRequests.length" class="space-y-2">
                        <Link
                            v-for="r in recentRequests"
                            :key="r.id"
                            :href="`/admin/information-requests/${r.id}`"
                            class="block p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition group"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-0.5">
                                <span class="font-mono text-[11px] font-semibold text-[#0b2b4b] dark:text-cyan-400">
                                    {{ r.ticket_number }}
                                </span>
                                        <span
                                            class="px-1.5 py-0.5 text-[9px] rounded-full font-medium whitespace-nowrap"
                                            :class="requestStatusConfig[r.status]?.class ?? 'bg-gray-100 text-gray-700'"
                                        >
                                    {{ requestStatusConfig[r.status]?.label ?? r.status }}
                                </span>
                                    </div>
                                    <p class="text-xs font-medium text-gray-900 dark:text-white truncate">
                                        {{ r.name }}
                                    </p>
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate">
                                        {{ r.target_opd_name }}
                                    </p>
                                </div>
                                <span class="text-[10px] text-gray-400 dark:text-gray-500 whitespace-nowrap shrink-0">
                            {{ formatDate(r.created_at) }}
                        </span>
                            </div>
                        </Link>
                    </div>
                    <p v-else class="text-sm text-gray-500 dark:text-gray-400 text-center py-6">
                        Belum ada permintaan masuk.
                    </p>
                </div>
            </div>
        </div>
        <!-- ==== Grafik ==== -->
        <div class="grid gap-4 md:grid-cols-2">
            <!-- Dokumen per Bulan -->
            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4">
                <h3 class="font-semibold text-gray-900 dark:text-white mb-4">
                    Dokumen per Bulan
                </h3>
                <div v-if="documentsPerMonth.length" class="flex items-end gap-1 h-48">
                    <div
                        v-for="(item, i) in documentsPerMonth"
                        :key="i"
                        class="flex-1 flex flex-col items-center gap-1 group"
                    >
                        <div class="text-xs text-gray-500 dark:text-gray-400 opacity-0 group-hover:opacity-100 transition">
                            {{ item.count }}
                        </div>
                        <div
                            class="w-full bg-blue-500 hover:bg-blue-600 rounded-t transition-all"
                            :style="{ height: `${(item.count / maxDocCount(documentsPerMonth)) * 100}%`, minHeight: '4px' }"
                        ></div>
                        <div class="text-[10px] text-gray-500 dark:text-gray-400 truncate w-full text-center">
                            {{ item.label }}
                        </div>
                    </div>
                </div>
                <p v-else class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">
                    Belum ada data dokumen.
                </p>
            </div>

            <!-- Top 5 Jenis Dokumen -->
            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4">
                <h3 class="font-semibold text-gray-900 dark:text-white mb-4">
                    Top 5 Jenis Dokumen
                </h3>
                <div v-if="topTypes.length" class="space-y-3">
                    <div v-for="type in topTypes" :key="type.name" class="space-y-1">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-700 dark:text-gray-300 font-medium">
                                {{ type.name }}
                            </span>
                            <span class="text-gray-500 dark:text-gray-400 text-xs">
                                {{ type.documents_count }} dokumen
                            </span>
                        </div>
                        <div class="w-full h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div
                                class="h-full bg-emerald-500 rounded-full transition-all"
                                :style="{ width: `${(type.documents_count / maxTypeCount(topTypes)) * 100}%` }"
                            ></div>
                        </div>
                    </div>
                </div>
                <p v-else class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">
                    Belum ada jenis dokumen.
                </p>
            </div>
        </div>

        <!-- ==== Top 5 Dokumen Paling Banyak Dilihat ==== -->
        <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                    <Eye class="w-4 h-4 text-orange-500" />
                    Top 5 Dokumen Paling Banyak Dilihat
                </h3>
                <Link href="/admin/documents" class="text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400">
                    Lihat semua →
                </Link>
            </div>

            <div v-if="topViewedDocuments.length" class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <th class="text-left py-2 px-2 font-medium text-gray-500 dark:text-gray-400 w-8">#</th>
                            <th class="text-left py-2 px-2 font-medium text-gray-500 dark:text-gray-400">Judul Dokumen</th>
                            <th class="text-left py-2 px-2 font-medium text-gray-500 dark:text-gray-400 hidden md:table-cell">Instansi</th>
                            <th class="text-right py-2 px-2 font-medium text-gray-500 dark:text-gray-400">Statistik</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <tr
                            v-for="(doc, index) in topViewedDocuments"
                            :key="doc.id"
                            class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                        >
                            <!-- Rank -->
                            <td class="py-3 px-2">
                                <span
                                    class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold"
                                    :class="[
                                        index === 0 ? 'bg-yellow-100 text-yellow-700' :
                                        index === 1 ? 'bg-gray-200 text-gray-700' :
                                        index === 2 ? 'bg-orange-100 text-orange-700' :
                                        'bg-gray-100 text-gray-500'
                                    ]"
                                >
                                    {{ index + 1 }}
                                </span>
                            </td>

                            <!-- Judul -->
                            <td class="py-3 px-2">
                                <Link
                                    :href="`/admin/documents/${doc.id}/edit`"
                                    class="font-medium text-gray-900 dark:text-white hover:text-blue-600 line-clamp-1"
                                >
                                    {{ doc.title }}
                                </Link>
                            </td>

                            <!-- Instansi -->
                            <td class="py-3 px-2 text-gray-500 dark:text-gray-400 hidden md:table-cell">
                                {{ doc.opd_name }}
                            </td>

                            <!-- Statistik -->
                            <td class="py-3 px-2 text-right">
                                <div class="flex flex-col items-end gap-1">
                                    <span class="inline-flex items-center gap-1 text-orange-600 dark:text-orange-400 font-semibold text-xs">
                                        <Eye class="w-3 h-3" /> {{ formatNumber(doc.views) }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-blue-600 dark:text-blue-400 text-xs">
                                        <Download class="w-3 h-3" /> {{ formatNumber(doc.downloads) }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p v-else class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">
                Belum ada dokumen yang dilihat.
            </p>
        </div>
        <!-- ==== Dokumen Terbaru & User Terbaru ==== -->
        <div class="grid gap-4" :class="can('user.view') ? 'md:grid-cols-3' : 'grid-cols-1'">
            <!-- Dokumen Terbaru (2/3) -->
            <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4" :class="can('user.view') ? 'md:col-span-2' : ''">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white">
                        Dokumen Terbaru
                    </h3>
                    <Link href="/admin/documents" class="text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400">
                        Lihat semua →
                    </Link>
                </div>

                <div v-if="recentDocuments.length" class="space-y-3">
                    <div
                        v-for="doc in recentDocuments"
                        :key="doc.id"
                        class="flex items-start gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition"
                    >
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <Link
                                    :href="`/admin/documents/${doc.id}/edit`"
                                    class="font-medium text-gray-900 dark:text-white hover:text-blue-600 truncate"
                                >
                                    {{ doc.title }}
                                </Link>
                                <span
                                    class="px-2 py-0.5 text-[10px] rounded-full font-medium whitespace-nowrap"
                                    :class="doc.is_published
                                        ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'
                                        : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400'"
                                >
                                    {{ doc.is_published ? 'Published' : 'Pending' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                <span>{{ doc.opd_name }}</span>
                                <span>•</span>
                                <span>{{ doc.type }}</span>
                                <span>•</span>
                                <span>{{ formatDate(doc.created_at) }}</span>
                            </div>
                        </div>
                        <Link
                            :href="`/admin/documents/${doc.id}/edit`"
                            class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition shrink-0"
                        >
                            <Pen class="w-4 h-4" />
                        </Link>
                    </div>
                </div>
                <p v-else class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">
                    Belum ada dokumen.
                </p>
            </div>

            <!-- User Terbaru (1/3) -->
            <div v-if="can('user.view')" class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white">
                        User Terbaru
                    </h3>
                    <Link href="/admin/users" class="text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400">
                        Lihat semua →
                    </Link>
                </div>

                <div v-if="recentUsers.length" class="space-y-3">
                    <div
                        v-for="user in recentUsers"
                        :key="user.id"
                        class="flex items-center gap-3"
                    >
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-purple-500 to-blue-500 flex items-center justify-center text-white text-sm font-medium shrink-0">
                            {{ user.name.charAt(0).toUpperCase() }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                {{ user.name }}
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                {{ user.email }}
                            </div>
                        </div>
                    </div>
                </div>
                <p v-else class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">
                    Belum ada user.
                </p>
            </div>
        </div>
        <!-- ==== Status PPID Pelaksana (hanya jika punya permission) ==== -->
        <div
            v-if="can('ppid-pelaksana.create') && ppidBelumDiperbarui && ppidSudahDiperbarui"
            class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4"
        >
            <!-- Header -->
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                    <Building2 class="w-4 h-4 text-indigo-500" />
                    Status Data PPID Pelaksana
                    <span v-if="ppidCounts" class="text-xs font-normal text-gray-500 dark:text-gray-400">
                ({{ ppidCounts.total }} total)
            </span>
                </h3>
                <Link
                    href="/admin/ppid-pelaksana"
                    class="text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400"
                >
                    Kelola semua →
                </Link>
            </div>

            <!-- Dua kolom -->
            <div class="grid gap-4 md:grid-cols-2">

                <!-- ==== Kolom: BELUM diperbarui ==== -->
                <div class="rounded-lg border border-yellow-200 dark:border-yellow-900/50 overflow-hidden">
                    <div class="flex items-center justify-between px-3 py-2 bg-yellow-50 dark:bg-yellow-900/20 border-b border-yellow-200 dark:border-yellow-900/50">
                        <div class="flex items-center gap-2">
                            <CircleAlert class="w-4 h-4 text-yellow-600 dark:text-yellow-400" />
                            <span class="text-sm font-semibold text-yellow-700 dark:text-yellow-400">
                        Belum Diperbarui
                    </span>
                        </div>
                        <span class="px-2 py-0.5 text-[10px] rounded-full bg-yellow-200 dark:bg-yellow-800 text-yellow-800 dark:text-yellow-200 font-bold">
                    {{ ppidBelumDiperbarui.length }}
                </span>
                    </div>

                    <div v-if="ppidBelumDiperbarui.length" class="max-h-72 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-700/50">
                        <div
                            v-for="p in ppidBelumDiperbarui"
                            :key="p.id"
                            class="flex items-center gap-2 px-3 py-2 hover:bg-yellow-50/50 dark:hover:bg-yellow-900/10 transition"
                        >
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    {{ p.nama }}
                                </div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400 truncate">
                                    {{ p.kategori ?? '-' }} • {{ p.skpd_code }}
                                </div>
                            </div>
                            <Link
                                :href="`/admin/ppid-pelaksana/${p.id}/edit`"
                                class="text-[11px] px-2 py-1 rounded-md bg-yellow-500 hover:bg-yellow-600 text-white font-medium transition shrink-0"
                            >
                                Perbarui
                            </Link>
                        </div>
                    </div>

                    <p v-else class="text-sm text-gray-500 dark:text-gray-400 text-center py-6 flex items-center justify-center gap-2">
                        <CheckCircle2 class="w-4 h-4 text-green-500" />
                        Semua sudah diperbarui 🎉
                    </p>
                </div>

                <!-- ==== Kolom: SUDAH diperbarui ==== -->
                <div class="rounded-lg border border-green-200 dark:border-green-900/50 overflow-hidden">
                    <div class="flex items-center justify-between px-3 py-2 bg-green-50 dark:bg-green-900/20 border-b border-green-200 dark:border-green-900/50">
                        <div class="flex items-center gap-2">
                            <CheckCircle2 class="w-4 h-4 text-green-600 dark:text-green-400" />
                            <span class="text-sm font-semibold text-green-700 dark:text-green-400">
                        Sudah Diperbarui
                    </span>
                        </div>
                        <span class="px-2 py-0.5 text-[10px] rounded-full bg-green-200 dark:bg-green-800 text-green-800 dark:text-green-200 font-bold">
                    {{ ppidSudahDiperbarui.length }}
                </span>
                    </div>

                    <div v-if="ppidSudahDiperbarui.length" class="max-h-72 overflow-y-auto divide-y divide-gray-100 dark:divide-gray-700/50">
                        <div
                            v-for="p in ppidSudahDiperbarui"
                            :key="p.id"
                            class="flex items-center gap-2 px-3 py-2 hover:bg-green-50/50 dark:hover:bg-green-900/10 transition"
                        >
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    {{ p.nama }}
                                </div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400 truncate">
                                    {{ p.kategori ?? '-' }} • {{ p.skpd_code }}
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-[10px] text-gray-400 dark:text-gray-500">Update</div>
                                <div class="text-[11px] text-gray-600 dark:text-gray-300 font-medium whitespace-nowrap">
                                    {{ formatDate(p.last_update) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <p v-else class="text-sm text-gray-500 dark:text-gray-400 text-center py-6">
                        Belum ada yang diperbarui.
                    </p>
                </div>
            </div>
        </div>


        <!-- ==== Quick Actions ==== -->
        <div class="rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white dark:bg-gray-800 p-4">
            <h3 class="font-semibold text-gray-900 dark:text-white mb-3">
                Aksi Cepat
            </h3>
            <div class="flex flex-wrap gap-2">
                <Link
                    href="/admin/documents/create"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition"
                >
                    <BookType class="w-4 h-4" /> Unggah Dokumen
                </Link>
                <Link
                    v-if="can('document-type.create')"
                    href="/admin/document-types/create"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition"
                >
                    <BookCopy class="w-4 h-4" /> Jenis Dokumen Baru
                </Link>
                <Link
                    v-if="can('user.view')"
                    href="/admin/users"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition"
                >
                    <UsersIcon class="w-4 h-4" /> Kelola User
                </Link>
                <Link
                    v-if="can('information-request.view')"
                    href="/admin/information-requests"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-medium rounded-lg transition"
                >
                    <Inbox class="w-4 h-4" /> Permintaan Informasi
                </Link>
                <Link
                    href="/"
                    target="_blank"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition"
                >
                    <Eye class="w-4 h-4" /> Lihat Website
                </Link>

            </div>
        </div>
    </div>
</template>

<style scoped>
</style>
