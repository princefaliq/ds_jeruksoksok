import { ref, onMounted, onBeforeUnmount, watch, type Ref } from 'vue';
import Sortable from 'sortablejs';

interface UseSortableOptions<T> {
    /**
     * Ref ke elemen DOM container.
     */
    containerRef: Ref<HTMLElement | null>;

    /**
     * Ref ke array data yang di-sort.
     */
    listRef: Ref<T[]>;

    /**
     * Selector handle drag (default `.drag-handle`).
     */
    handle?: string;

    /**
     * Nama group — memungkinkan drag antar list.
     */
    group?: string;

    /**
     * Callback saat drag selesai.
     */
    onEnd?: () => void;
}

export function useSortable<T>(options: UseSortableOptions<T>) {
    const {
        containerRef,
        listRef,
        handle = '.drag-handle',
        group = 'default',
        onEnd,
    } = options;

    const instance = ref<Sortable | null>(null);
    const ready = ref(false);

    const init = () => {
        if (!containerRef.value) return;

        instance.value = Sortable.create(containerRef.value, {
            handle,
            group,
            animation: 200,
            ghostClass: 'drag-ghost',
            chosenClass: 'drag-chosen',
            dragClass: 'drag-active',
            fallbackOnBody: true,
            swapThreshold: 0.65,
            invertSwap: true,
            emptyInsertThreshold: 20,
            onEnd: (evt) => {
                const { oldIndex, newIndex } = evt;

                if (oldIndex === undefined || newIndex === undefined) return;
                if (oldIndex === newIndex) return;

                // Manipulasi array sesuai SortableJS
                const list = [...listRef.value];
                const [moved] = list.splice(oldIndex, 1);
                list.splice(newIndex, 0, moved);
                listRef.value = list;

                onEnd?.();
            },
        });

        ready.value = true;
    };

    const destroy = () => {
        instance.value?.destroy();
        instance.value = null;
        ready.value = false;
    };

    onMounted(() => {
        // Beri waktu Vue render dulu
        requestAnimationFrame(() => init());
    });

    onBeforeUnmount(() => destroy());

    // Re-init kalau container berubah (karena v-if)
    watch(containerRef, (el) => {
        if (el && !instance.value) {
            requestAnimationFrame(() => init());
        } else if (!el && instance.value) {
            destroy();
        }
    });

    return { instance, ready, init, destroy };
}