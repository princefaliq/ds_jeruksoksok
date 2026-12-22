
import { watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';

export function useFlash() {
    const page = usePage();
    const { success, error, warning, info } = useSweetAlert();

    watch(
        () => page.props.flash,
        (flash: any) => {
            if (!flash) return;

            if (flash.success) success(flash.success);
            if (flash.error)   error(flash.error);
            if (flash.warning) warning(flash.warning);
            if (flash.info)    info(flash.info);
        },
        { deep: true, immediate: true }
    );
}
