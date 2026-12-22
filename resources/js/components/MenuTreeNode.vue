<script setup lang="ts">
import { ref, onMounted, onBeforeUnmount, nextTick, watch } from 'vue';
import Sortable from 'sortablejs';
import {
    GripVertical, FileText, Link2, Route as RouteIcon,
    ChevronDown, ChevronRight,
} from '@lucide/vue';

// ============================================
// Types
// ============================================
export interface MenuNode {
    id: number;
    name: string;
    type: 'page' | 'url' | 'path';
    link: string | null;
    parent_id: number | null;
    order: number;
    page?: { id: number; title: string; slug: string } | null;
    children?: MenuNode[] | null;
}

// ============================================
// Props & Emits
// ============================================
const props = defineProps<{
    nodes: MenuNode[];
    level?: number;
}>();

const emit = defineEmits<{
    (e: 'change'): void;
}>();

const currentLevel = props.level ?? 0;

// ============================================
// State
// ============================================
const localNodes = ref<MenuNode[]>(props.nodes);
const containerRef = ref<HTMLElement | null>(null);
const collapsed = ref<Set<number>>(new Set());
let sortable: Sortable | null = null;

// Sync props → local
watch(
    () => props.nodes,
    (val) => {
        localNodes.value = val;
    },
);

// ============================================
// Collapse / expand
// ============================================
const toggleCollapse = (id: number) => {
    const next = new Set(collapsed.value);
    if (next.has(id)) next.delete(id);
    else next.add(id);
    collapsed.value = next;
};

const isCollapsed = (id: number) => collapsed.value.has(id);

// ============================================
// Helpers
// ============================================
const typeIcon = (type: MenuNode['type']) => ({
    page: FileText,
    url:  Link2,
    path: RouteIcon,
}[type] ?? FileText);

const typeBadge = (type: MenuNode['type']) => ({
    page: 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300',
    url:  'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300',
    path: 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300',
}[type] ?? 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300');

const targetDisplay = (node: MenuNode) => {
    if (node.type === 'page' && node.page) {
        return '/' + node.page.slug.replace(/^\/+/, '');
    }
    if (node.type === 'path' && node.link) {
        return node.link === '/' ? '/' : '/' + node.link.replace(/^\/+/, '');
    }
    return node.link || '—';
};

// ============================================
// SortableJS init
// ============================================
const initSortable = () => {
    if (!containerRef.value || sortable) return;

    sortable = Sortable.create(containerRef.value, {
        // ⭐ Handle unik per level — isolasi drag
        handle: `.drag-handle-level-${currentLevel}`,

        // ⭐ Group sama untuk semua level → bisa pindah antar level
        group: {
            name: 'menu-items',
            pull: true,
            put: true,
        },

        animation: 200,
        ghostClass: 'drag-ghost',
        chosenClass: 'drag-chosen',
        dragClass: 'drag-active',

        // ⭐ Setting penting untuk nested drop
        fallbackOnBody: true,
        swapThreshold: 0.65,
        invertSwap: true,
        emptyInsertThreshold: 30,

        // ⭐ Cegah drop ke diri sendiri
        onMove: (evt) => {
            const dragged = evt.dragged;
            const related = evt.related;

            if (!dragged || !related) return true;
            if (dragged.dataset.id === related.dataset.id) return false;

            return true;
        },

        onEnd: () => {
            emit('change');
        },
    });
};

const destroySortable = () => {
    sortable?.destroy();
    sortable = null;
};

// ============================================
// Lifecycle
// ============================================
onMounted(async () => {
    await nextTick();
    requestAnimationFrame(() => initSortable());
});

onBeforeUnmount(() => destroySortable());

watch(containerRef, (el) => {
    if (el && !sortable) {
        requestAnimationFrame(() => initSortable());
    } else if (!el && sortable) {
        destroySortable();
    }
});
</script>

<template>
    <div ref="containerRef" class="menu-tree-level space-y-1">
        <div
            v-for="node in localNodes"
            :key="node.id"
            class="menu-node"
            :data-id="node.id"
        >
            <!-- ============================================
                 NODE HEADER
                 ============================================ -->
            <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-700 rounded-xl hover:border-blue-300 dark:hover:border-blue-700 transition">
                <!-- Drag handle (per level) -->
                <div
                    :class="[
                        'cursor-grab active:cursor-grabbing p-1 text-gray-400 hover:text-blue-500 transition',
                        `drag-handle-level-${currentLevel}`
                    ]"
                >
                    <GripVertical class="w-5 h-5" />
                </div>

                <!-- Collapse toggle -->
                <button
                    v-if="node.children?.length"
                    type="button"
                    @click="toggleCollapse(node.id)"
                    class="p-1 text-gray-500 hover:text-blue-600 transition cursor-pointer"
                >
                    <component
                        :is="isCollapsed(node.id) ? ChevronRight : ChevronDown"
                        class="w-4 h-4"
                    />
                </button>
                <div v-else class="w-6"></div>

                <!-- Type icon -->
                <div class="w-9 h-9 rounded-lg bg-blue-500 flex items-center justify-center text-white shrink-0">
                    <component :is="typeIcon(node.type)" class="w-4 h-4" />
                </div>

                <!-- Info -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-sm font-medium text-gray-900 dark:text-white truncate">
                            {{ node.name }}
                        </span>
                        <span :class="['text-[10px] px-1.5 py-0.5 rounded font-medium uppercase tracking-wide', typeBadge(node.type)]">
                            {{ node.type }}
                        </span>
                        <span
                            v-if="node.children?.length"
                            class="text-[10px] px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-medium"
                        >
                            {{ node.children.length }} child
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-mono truncate mt-0.5">
                        {{ targetDisplay(node) }}
                    </p>
                </div>
            </div>

            <!-- ============================================
                 CHILDREN CONTAINER
                 ⭐ SELALU RENDER — supaya bisa jadi drop target
                 ============================================ -->
            <div
                class="menu-children-wrapper mt-1 ml-10 pl-4 border-l-2 border-dashed border-gray-200 dark:border-gray-700 transition-colors"
                :data-parent-id="node.id"
                :class="{
                    'menu-children-empty': !node.children?.length,
                    'hidden': isCollapsed(node.id) && !!node.children?.length,
                }"
            >
                <MenuTreeNode
                    :nodes="node.children ?? []"
                    :level="currentLevel + 1"
                    @change="$emit('change')"
                />
            </div>
        </div>
    </div>
</template>

<script lang="ts">
export default {
    name: 'MenuTreeNode',
};
</script>

<style scoped>
/* Touch action untuk drag handle semua level */
.drag-handle-level-0,
.drag-handle-level-1,
.drag-handle-level-2,
.drag-handle-level-3,
.drag-handle-level-4,
.drag-handle-level-5 {
    touch-action: none;
}

/* Children wrapper — selalu ada, min height untuk drop zone */
.menu-children-wrapper {
    min-height: 12px;
    border-radius: 8px;
    transition: background-color 150ms, border-color 150ms;
}

/* Kalau kosong — kasih visual drop zone */
.menu-children-empty {
    min-height: 24px;
    background: rgba(59, 130, 246, 0.02);
    padding-top: 2px;
    padding-bottom: 2px;
}

.menu-children-empty:hover {
    background: rgba(59, 130, 246, 0.08);
    border-left-color: rgb(59 130 246) !important;
}

/* SortableJS state classes */
:deep(.drag-ghost) {
    opacity: 0.4;
    background: rgb(59 130 246 / 0.1);
    border: 1px dashed rgb(59 130 246 / 0.5) !important;
}

:deep(.drag-chosen) {
    box-shadow: 0 10px 25px rgb(0 0 0 / 0.1);
}

:deep(.drag-active) {
    opacity: 0.9;
    transform: rotate(1deg);
    box-shadow: 0 20px 40px rgb(0 0 0 / 0.15);
}
</style>