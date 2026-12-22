<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import type { NavItem } from '@/types';
import {
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

defineProps<{ items: NavItem[] }>();

const page = usePage();
const isActive = (href?: string) => {
    if (!href) return false;
    const path = href.split('?')[0];
    const current = page.url.split('?')[0];
    return current === path || current.startsWith(path + '/');
};
</script>

<template>
    <!-- ⬇️ Hanya item, tanpa SidebarGroup & Label -->
    <SidebarMenuItem v-for="item in items" :key="item.title">
        <SidebarMenuButton
            as-child
            :is-active="isActive(typeof item.href === 'string' ? item.href : item.href?.url)"
            :tooltip="item.title"
        >
            <Link :href="item.href">
                <component :is="item.icon" />
                <span>{{ item.title }}</span>
            </Link>
        </SidebarMenuButton>
    </SidebarMenuItem>
</template>