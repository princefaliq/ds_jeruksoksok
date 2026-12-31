<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    BookOpen, FolderGit2, LayoutGrid, Users, Shield, ShieldCheck,
    Settings2, File, List, Newspaper, FolderTree, Tag, Settings, 
    UserStar, Link as LinkIcon, BookImage, Building, ClockFading, Image,
    Info,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
// import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import NavCollapsible from '@/components/NavCollapsible.vue';

// ⬇️ Pakai tipe dari navigation.ts (bukan nav.ts)
import type { NavItem } from '@/types/navigation';

import {
    Sidebar, SidebarContent, SidebarFooter, SidebarHeader,
    SidebarMenu, SidebarMenuButton, SidebarMenuItem,
    SidebarGroup, SidebarGroupLabel,
} from '@/components/ui/sidebar';

import { dashboard } from '@/routes/admin';
import { index as usersIndex }        from '@/routes/users';
import { index as permissionsIndex }  from '@/routes/permissions';
import { index as rolesIndex }        from '@/routes/roles';
import { index as pagesIndex }        from '@/routes/pages';
import { index as menuItemsIndex }    from '@/routes/menu-items';
import { index as articlesIndex }     from '@/routes/articles';
import { index as categoriesIndex }   from '@/routes/categories';
import { index as tagsIndex }         from '@/routes/tags';
import { index as settingsIndex }     from '@/routes/settings';
import { index as activityLogIndex } from '@/routes/activity-logs';
import { index as heroSlidesIndex } from '@/routes/hero-slides';
import { edit as profilIndex } from '@/routes/profil';
import { index as layananTerkaitIndex } from '@/routes/layanan-terkait';
import { index as galeriIndex } from '@/routes/galeri';
import { usePermission } from '@/composables/usePermission';


const page = usePage();
const { can } = usePermission();

// ============ URL shortcuts ============
const urls: Record<string, string> = {
    dashboard:   dashboard().url as string,
    users:       usersIndex().url as string,
    permissions: permissionsIndex().url as string,
    roles:       rolesIndex().url as string,
    pages:       pagesIndex().url as string,
    menuItems:   menuItemsIndex().url as string,
    articles:    articlesIndex().url as string,
    categories:  categoriesIndex().url as string,
    tags:        tagsIndex().url as string,
    settings:    settingsIndex().url as string,
    activityLogs: activityLogIndex().url as string,
    heroSlides: heroSlidesIndex().url as string,
    profil: profilIndex().url as string,
    layananTerkait: layananTerkaitIndex().url as string,
    galeri: galeriIndex().url as string,
  
};

// ============ Helpers ============
const filterByPermission = (nodes: NavItem[]): NavItem[] => {
    return nodes
        .map((node) => {
            if (node.children && node.children.length) {
                const filteredChildren = filterByPermission(node.children);
                const parentAllowed = node.permission ? can(node.permission) : true;

                if (!parentAllowed) return null;
                if (!filteredChildren.length && !node.href) return null;

                return { ...node, children: filteredChildren };
            }
            return node.permission && !can(node.permission) ? null : node;
        })
        .filter((n): n is NavItem => n !== null);
};

// ============ MENU UTAMA ============
const navItems = computed<NavItem[]>(() =>
    filterByPermission([
        { title: 'Dashboard', href: urls.dashboard, icon: LayoutGrid },
        { title: 'Menu Items', href: urls.menuItems, icon: List, permission: 'menu-item.view' },
        { title: 'Pages', href: urls.pages, icon: File, permission: 'page.view' },
        {
            title: 'Content',
            icon: Newspaper,
            children: [
                { title: 'Articles',   href: urls.articles,   icon: Newspaper,  permission: 'article.view' },
                { title: 'Categories', href: urls.categories, icon: FolderTree, permission: 'category.view' },
                { title: 'Tags',       href: urls.tags,       icon: Tag,        permission: 'tag.view' },
            ],
        },
        { title: 'Hero Slides', href: urls.heroSlides, icon: Image, permission: 'hero-slide.view' },
        { title: 'Profile', href: urls.profil, icon: UserStar, permission: 'profil.edit' },
        { title: 'Layanan Terkait', href: urls.layananTerkait, icon: LinkIcon, permission: 'layanan-terkait.view' },
        { title: 'Galeri', href: urls.galeri, icon: BookImage, permission: 'galeri.view' },
        {
            title: 'Access Control',
            icon: Settings2,
            children: [
                { title: 'Users',       href: urls.users,       icon: Users,       permission: 'user.view' },
                { title: 'Roles',       href: urls.roles,       icon: ShieldCheck, permission: 'role.view' },
                { title: 'Permissions', href: urls.permissions, icon: Shield,      permission: 'permission.view' },
                { title: 'Activity Log', href: urls.activityLogs, icon: ClockFading, permission: 'activity-log.view' },
            ],
        },
        { title: 'Settings', href: urls.settings, icon: Settings, permission: 'setting.view' },
    ]),
);

const footerNavItems: NavItem[] = [
    { title: 'Repository',    href: 'https://github.com/laravel/vue-starter-kit', icon: FolderGit2 },
    { title: 'Documentation', href: 'https://laravel.com/docs/starter-kits#vue',  icon: BookOpen },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard().url">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <SidebarGroup>
                <SidebarGroupLabel>Platform</SidebarGroupLabel>
                <SidebarMenu>
                    <template v-for="item in navItems" :key="item.title">
                        <NavCollapsible
                            v-if="item.children && item.children.length"
                            :title="item.title"
                            :icon="item.icon"
                            :items="item.children"
                        />
                        <NavMain
                            v-else
                            :items="[item]"
                        />
                    </template>
                </SidebarMenu>
            </SidebarGroup>
        </SidebarContent>

        <SidebarFooter>
            <!-- <NavFooter :items="footerNavItems" /> -->
            <NavUser />
        </SidebarFooter>
    </Sidebar>
</template>