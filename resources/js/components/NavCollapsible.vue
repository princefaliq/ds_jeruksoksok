<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronRight } from '@lucide/vue';
import { computed } from 'vue';
import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/components/ui/collapsible';
import {
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
    useSidebar, // <-- 1. Import useSidebar
} from '@/components/ui/sidebar';
import {
    DropdownMenu, // <-- 2. Import DropdownMenu untuk mode collapsed
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import type { NavItem } from '@/types/navigation';

const props = defineProps<{
    title: string;
    icon?: any;
    items: NavItem[];
}>();

const page = usePage();
const { state, isMobile } = useSidebar(); // <-- 3. Ambil state sidebar

const isActive = (href?: any) => {
    if (!href) return false;
    const url = typeof href === 'string' ? href : href?.url;
    if (!url) return false;
    const path = url.split('?')[0];
    const current = page.url.split('?')[0];
    return current === path || current.startsWith(path + '/');
};

const isGroupActive = computed(() =>
    props.items.some((item) => {
        if (item.href && isActive(item.href)) return true;
        if (item.children?.length) {
            return item.children.some((c) => c.href && isActive(c.href));
        }
        return false;
    }),
);
</script>

<template>
    <SidebarMenuItem>
        <!-- ========================================== -->
        <!-- MODE 1: COLLAPSED (Hanya Ikon, Munculkan Popup) -->
        <!-- ========================================== -->
        <template v-if="state === 'collapsed' && !isMobile">
            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <SidebarMenuButton
                        :tooltip="title"
                        :is-active="isGroupActive"
                        class="cursor-pointer"
                    >
                        <component :is="icon" v-if="icon" />
                        <span>{{ title }}</span>
                        <ChevronRight class="ml-auto" />
                    </SidebarMenuButton>
                </DropdownMenuTrigger>

                <!-- Popup menu muncul di sebelah kanan ikon -->
                <DropdownMenuContent side="right" align="start" class="w-48">
                    <DropdownMenuLabel>{{ title }}</DropdownMenuLabel>
                    <DropdownMenuSeparator />

                    <template v-for="sub in items" :key="sub.title">
                        <!-- Nested sub-menu di dalam popup (hanya 1 level untuk kesederhanaan) -->
                        <DropdownMenuItem
                            v-if="sub.href"
                            as-child
                            :class="{'bg-accent': isActive(sub.href)}"
                        >
                            <Link :href="sub.href" class="cursor-pointer w-full flex items-center gap-2">
                                <component :is="sub.icon" v-if="sub.icon" class="w-4 h-4" />
                                <span>{{ sub.title }}</span>
                            </Link>
                        </DropdownMenuItem>

                        <!-- Jika ada nested lebih dalam, Anda bisa menambahkan DropdownMenuSub di sini -->
                    </template>
                </DropdownMenuContent>
            </DropdownMenu>
        </template>

        <!-- ========================================== -->
        <!-- MODE 2: EXPANDED / MOBILE (Accordion Biasa) -->
        <!-- ========================================== -->
        <template v-else>
            <Collapsible
                :default-open="isGroupActive"
                class="group/collapsible"
            >
                <CollapsibleTrigger as-child>
                    <SidebarMenuButton
                        :tooltip="title"
                        :is-active="isGroupActive"
                        class="cursor-pointer"
                    >
                        <component :is="icon" v-if="icon" />
                        <span>{{ title }}</span>
                        <ChevronRight
                            class="ml-auto transition-transform duration-200 group-data-[state=open]/collapsible:rotate-90"
                        />
                    </SidebarMenuButton>
                </CollapsibleTrigger>

                <CollapsibleContent>
                    <SidebarMenuSub>
                        <template
                            v-for="sub in items"
                            :key="sub.title"
                        >
                            <!-- Nested: sub punya children → recurse -->
                            <NavCollapsible
                                v-if="sub.children && sub.children.length"
                                :title="sub.title"
                                :icon="sub.icon"
                                :items="sub.children"
                            />

                            <!-- Leaf: sub punya href → link -->
                            <SidebarMenuSubItem v-else-if="sub.href">
                                <SidebarMenuSubButton
                                    as-child
                                    :is-active="isActive(sub.href)"
                                >
                                    <Link :href="sub.href">
                                        <component :is="sub.icon" v-if="sub.icon" />
                                        <span>{{ sub.title }}</span>
                                    </Link>
                                </SidebarMenuSubButton>
                            </SidebarMenuSubItem>
                        </template>
                    </SidebarMenuSub>
                </CollapsibleContent>
            </Collapsible>
        </template>
    </SidebarMenuItem>
</template>
