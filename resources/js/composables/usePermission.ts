// resources/js/composables/usePermission.ts

import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function usePermission() {
    const page = usePage();

    const permissions = computed<string[]>(() => {
        return (page.props.auth as any)?.permissions ?? [];
    });

    const roles = computed<string[]>(() => {
        return (page.props.auth as any)?.roles ?? [];
    });

    /**
     * Cek apakah user punya permission tertentu.
     * - Kalau permission kosong → return true (item tanpa permission selalu tampil).
     * - Super-admin bypass: sesuaikan dengan nama role Anda.
     */
    const can = (permission?: string): boolean => {
        if (!permission) return true;

        // ⬇️ Sesuaikan dengan nama role Anda (pakai spasi sesuai DB)
        // Kalau tidak mau hardcode, hapus blok ini — permission sudah cukup.
        if (roles.value.includes('super-admin')) {
            return true;
        }

        return permissions.value.includes(permission);
    };

    /** Cek salah satu dari beberapa permission */
    const canAny = (perms: string[]): boolean => {
        if (!perms?.length) return true;
        if (roles.value.includes('super admin')) return true;
        return perms.some((p) => permissions.value.includes(p));
    };

    /** Cek semua permission */
    const canAll = (perms: string[]): boolean => {
        if (!perms?.length) return true;
        if (roles.value.includes('super admin')) return true;
        return perms.every((p) => permissions.value.includes(p));
    };

    const hasRole = (role: string): boolean => {
        return roles.value.includes(role);
    };

    const hasAnyRole = (roleList: string[]): boolean => {
        return roleList.some((role) => roles.value.includes(role));
    };

    return {
        permissions,
        roles,
        can,
        canAny,
        canAll,
        hasRole,
        hasAnyRole,
    };
}
