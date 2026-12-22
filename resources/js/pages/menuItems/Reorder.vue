<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { Button } from '@/components/ui/button';
import MenuTreeNode, { type MenuNode } from '@/components/MenuTreeNode.vue';
import {
    ArrowLeft, Save, GripVertical, ChevronDown, Layers,
    RotateCcw, Info,
} from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Menu Items', href: '/admin/menu-items' },
            { title: 'Reorder', href: '/admin/menu-items/reorder' },
        ],
    },
});

const props = defineProps<{ tree: MenuNode[] }>();
const { success, error, confirmAction } = useSweetAlert();

// ============================================
// Deep clone — aman dari Vue Proxy
// ============================================
const cloneTree = (source: MenuNode[]): MenuNode[] =>
    JSON.parse(JSON.stringify(source));

// ============================================
// State
// ============================================
const localTree = ref<MenuNode[]>(cloneTree(props.tree));
const isDirty = ref(false);

// ============================================
// Handlers
// ============================================
const onChange = () => {
    // Rebuild tree dari DOM (karena SortableJS memindahkan DOM langsung)
    // SortableJS sudah pindahkan DOM, tapi data belum tentu sinkron.
    // Kita perlu baca ulang dari DOM.
    // Tapi SortableJS sudah panggil onEnd, dan kita re-flatten.
    isDirty.value = true;
};

const totalItems = computed(() => {
    const count = (nodes: MenuNode[]): number =>
        nodes.reduce((sum, n) => sum + 1 + count(n.children ?? []), 0);
    return count(localTree.value);
});

// ============================================
// Flatten tree → array { id, parent_id, order }
// Baca dari DOM (karena SortableJS pindahkan DOM langsung)
// ============================================
const flattenFromDOM = (): Array<{
    id: number;
    parent_id: number | null;
    order: number;
}> => {
    const result: Array<{ id: number; parent_id: number | null; order: number }> = [];

    const walk = (containerEl: HTMLElement, parentId: number | null) => {
        const nodes = containerEl.querySelectorAll(':scope > .menu-node');

        nodes.forEach((nodeEl, index) => {
            const id = Number((nodeEl as HTMLElement).dataset.id);
            if (!id) return;

            result.push({ id, parent_id: parentId, order: index });

            // Cari children container di dalam node ini
            const childrenContainer = nodeEl.querySelector(
                ':scope > div[data-parent-id="' + id + '"] > .menu-tree-level'
            );
            if (childrenContainer) {
                walk(childrenContainer as HTMLElement, id);
            }
        });
    };

    // Root container — kita cari dari ref
    const rootContainer = document.querySelector(
        '[data-menu-tree-root] .menu-tree-level'
    ) as HTMLElement | null;

    if (rootContainer) {
        walk(rootContainer, null);
    }

    return result;
};

// ============================================
// Submit
// ============================================
const submit = () => {
    const items = flattenFromDOM();

    router.post('/admin/menu-items/reorder', { items }, {
        preserveScroll: true,
        onSuccess: () => {
            isDirty.value = false;
            success('Urutan menu berhasil disimpan!');
        },
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) error(firstError as string);
        },
    });
};

const handleSubmit = () => {
    if (!isDirty.value) {
        success('Tidak ada perubahan.');
        return;
    }
    confirmAction('Simpan', 'Simpan urutan menu yang baru?', () => submit());
};

// ============================================
// Reset
// ============================================
const resetOrder = () => {
    confirmAction('Reset', 'Kembalikan ke urutan semula?', () => {
        localTree.value = cloneTree(props.tree);
        isDirty.value = false;
    });
};
</script>

<template>
    <Head title="Reorder Menu Items" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Reorder Menu Items
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Drag & drop untuk mengatur urutan dan hirarki menu
                </p>
            </div>

            <Link
                href="/admin/menu-items"
                class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Back to Menu Items
            </Link>
        </div>

        <!-- Info Banner -->
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-4 mb-6 flex items-start gap-3">
            <Info class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 shrink-0" />
            <div class="text-sm text-blue-800 dark:text-blue-200">
                <p class="font-medium mb-1">Cara mengatur urutan:</p>
                <ul class="list-disc list-inside space-y-0.5 text-blue-700 dark:text-blue-300">
                    <li>Drag ikon <GripVertical class="inline w-3 h-3" /> untuk memindahkan item</li>
                    <li>Drop <strong>ke bawah parent</strong> untuk menjadikannya child</li>
                    <li>Drop <strong>ke area root</strong> untuk mengembalikan jadi menu utama</li>
                    <li>Klik <ChevronDown class="inline w-3 h-3" /> untuk collapse/expand children</li>
                </ul>
            </div>
        </div>

        <!-- Tree Container -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div
                v-if="!localTree.length"
                class="text-center py-12 text-gray-500 dark:text-gray-400"
            >
                <Layers class="w-12 h-12 mx-auto mb-3 opacity-50" />
                <p class="text-sm">Belum ada menu item untuk diatur urutannya.</p>
                <Link
                    href="/admin/menu-items/create"
                    class="inline-block mt-3 text-blue-600 dark:text-blue-400 hover:underline text-sm font-medium"
                >
                    + Tambah menu item
                </Link>
            </div>

            <div v-else data-menu-tree-root>
                <MenuTreeNode
                    :nodes="localTree"
                    :level="0"
                    @change="onChange"
                />
            </div>
        </div>

        <!-- Action Bar -->
        <div
            v-if="localTree.length"
            class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-6"
        >
            <div class="flex items-center gap-2 text-sm">
                <span
                    v-if="isDirty"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 font-medium"
                >
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Ada perubahan belum disimpan
                </span>
                <span
                    v-else
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 font-medium"
                >
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                    Semua tersimpan
                </span>

                <span class="text-gray-400 dark:text-gray-500">
                    · {{ totalItems }} item
                </span>
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="button"
                    @click="resetOrder"
                    :disabled="!isDirty"
                    class="cursor-pointer h-10 px-6 inline-flex items-center justify-center gap-2 text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition font-medium text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <RotateCcw class="w-4 h-4" />
                    Reset
                </button>

                <Button
                    type="button"
                    @click="handleSubmit"
                    :disabled="!isDirty"
                    class="h-10 px-6 inline-flex items-center justify-center gap-2 cursor-pointer bg-linear-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none text-sm"
                >
                    <Save class="w-4 h-4" />
                    Simpan Urutan
                </Button>
            </div>
        </div>
    </div>
</template>

<style scoped>
* {
    transition-property: color, background-color, border-color, opacity, box-shadow, transform;
    transition-duration: 150ms;
}

/* Ghost — posisi target saat drag */
:deep(.drag-ghost) {
    opacity: 0.4;
    background: rgb(59 130 246 / 0.1);
    border: 1px dashed rgb(59 130 246 / 0.5) !important;
}

/* Chosen — item yang sedang dipilih */
:deep(.drag-chosen) {
    box-shadow: 0 10px 25px rgb(0 0 0 / 0.1);
}

/* Active — item yang sedang di-drag */
:deep(.drag-active) {
    opacity: 0.9;
    transform: rotate(1deg);
    box-shadow: 0 20px 40px rgb(0 0 0 / 0.15);
}
</style>