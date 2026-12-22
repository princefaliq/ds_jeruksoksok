<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import InputError from '@/components/InputError.vue';
import Heading from '@/components/Heading.vue';
import {
    ArrowLeft, Save, FileText, Link2, Route as RouteIcon,
    Tag, Layers, Network, CheckCircle, Check,
} from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Menu Items', href: '/admin/menu-items' },
            { title: 'Edit Menu Item', href: '#' },
        ],
    },
});

interface MenuItem {
    id: number;
    name: string;
    type: 'page' | 'url' | 'path';
    link: string | null;
    page_id: number | null;
    parent_id: number | null;
    order: number;
}

const props = defineProps<{
    menuItem: MenuItem;
    pages: Array<{ id: number; title: string; slug: string }>;
    parents: Array<{ id: number; name: string }>;
}>();

const { success, error, confirmAction } = useSweetAlert();

const form = useForm({
    name: props.menuItem.name,
    type: props.menuItem.type,
    link: props.menuItem.link ?? '',
    page_id: props.menuItem.page_id,
    parent_id: props.menuItem.parent_id,
    // ⛔ order dihapus — diatur di halaman reorder
});

// Tipe menu
const MENU_TYPES = [
    { value: 'page', label: 'Page', icon: FileText,  description: 'Link ke halaman internal' },
    { value: 'url',  label: 'URL',  icon: Link2,     description: 'Link ke URL eksternal' },
    { value: 'path', label: 'Path', icon: RouteIcon, description: 'Link ke path internal, contoh: halaman/berita' },
];

// Validasi
const isFormValid = computed(() => {
    if (!form.name.trim()) return false;
    if (form.type === 'page' && !form.page_id) return false;
    if ((form.type === 'url' || form.type === 'path') && !form.link.trim()) return false;
    return true;
});

// Preview target
const targetPreview = computed(() => {
    if (form.type === 'page') {
        const page = props.pages.find((p) => p.id === form.page_id);
        return page ? `/${page.slug}` : '— pilih page —';
    }
    if (form.type === 'path') {
        const raw = form.link.trim();
        if (raw === '' || raw === '/') return '/';
        return '/' + raw.replace(/^\/+/, '');
    }
    return form.link || '— belum diisi —';
});

const submit = () => {
    form.put(`/admin/menu-items/${props.menuItem.id}`, {
        onSuccess: () => {
            success('Menu item updated successfully!');
        },
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) error(firstError as string);
        },
    });
};

const handleSubmit = () => {
    confirmAction('Simpan', `Update menu item "${form.name}"?`, () => submit());
};

const resetForm = () => {
    form.name = props.menuItem.name;
    form.type = props.menuItem.type;
    form.link = props.menuItem.link ?? '';
    form.page_id = props.menuItem.page_id;
    form.parent_id = props.menuItem.parent_id;
    form.clearErrors();
};
</script>

<template>
    <Head title="Edit Menu Item" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Edit Menu Item
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Perbarui informasi menu item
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

        <!-- Form Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading
                variant="small"
                title="Menu Item Information"
                description="Perbarui informasi menu item di bawah ini"
                class="mb-6"
            />

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Name -->
                <div>
                    <Label for="name" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Name <span class="text-red-500">*</span>
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <Tag class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                        </div>
                        <Input
                            id="name"
                            v-model="form.name"
                            type="text"
                            placeholder="Home"
                            autofocus
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[
                                form.errors.name
                                    ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        />
                        <div v-if="form.name && !form.errors.name" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <CheckCircle class="h-5 w-5 text-green-500" />
                        </div>
                    </div>
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        Nama yang tampil di navigasi. Contoh: <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">Home</code>, <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">About Us</code>
                    </p>
                    <InputError class="mt-1.5 text-sm flex items-center gap-1" :message="form.errors.name">
                        <template v-slot:default="{ message }">
                            <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            {{ message }}
                        </template>
                    </InputError>
                </div>

                <!-- Type Selector -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <Layers class="h-5 w-5" />
                        Type <span class="text-red-500">*</span>
                    </Label>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label
                            v-for="t in MENU_TYPES"
                            :key="t.value"
                            class="flex flex-col items-start gap-1 p-3 border-2 rounded-xl cursor-pointer transition hover:scale-[1.02]"
                            :class="[
                                form.type === t.value
                                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300'
                            ]"
                        >
                            <input
                                type="radio"
                                :value="t.value"
                                v-model="form.type"
                                class="sr-only"
                            />
                            <div class="flex items-center gap-2 w-full">
                                <component
                                    :is="t.icon"
                                    class="w-4 h-4"
                                    :class="form.type === t.value ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500'"
                                />
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ t.label }}
                                </span>
                            </div>
                            <span class="text-xs text-gray-500 dark:text-gray-400 pl-6">
                                {{ t.description }}
                            </span>
                        </label>
                    </div>
                    <InputError class="mt-1.5 text-sm flex items-center gap-1" :message="form.errors.type">
                        <template v-slot:default="{ message }">
                            <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            {{ message }}
                        </template>
                    </InputError>
                </div>

                <!-- ============================================
                     CONDITIONAL: PAGE
                     ============================================ -->
                <div v-if="form.type === 'page'">
                    <Label for="page_id" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Page <span class="text-red-500">*</span>
                    </Label>
                    <Select v-model="form.page_id">
                        <SelectTrigger
                            id="page_id"
                            class="w-full mt-1.5 py-3 px-4 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white data-[placeholder]:text-gray-400"
                            :class="[
                                form.errors.page_id
                                    ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        >
                            <div class="flex items-center gap-2">
                                <FileText class="h-5 w-5 text-gray-400 shrink-0" />
                                <SelectValue placeholder="Pilih page" />
                            </div>
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="p in pages"
                                :key="p.id"
                                :value="p.id"
                            >
                                {{ p.title }} ({{ '/' + p.slug }})
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <InputError class="mt-1.5 text-sm flex items-center gap-1" :message="form.errors.page_id">
                        <template v-slot:default="{ message }">
                            <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            {{ message }}
                        </template>
                    </InputError>
                </div>

                <!-- ============================================
                     CONDITIONAL: URL / PATH
                     ============================================ -->
                <div v-if="form.type === 'url' || form.type === 'path'">
                    <Label for="link" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ form.type === 'url' ? 'URL' : 'Path' }} <span class="text-red-500">*</span>
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <component
                                :is="form.type === 'url' ? Link2 : RouteIcon"
                                class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition"
                            />
                        </div>
                        <Input
                            id="link"
                            v-model="form.link"
                            type="text"
                            :placeholder="form.type === 'url' ? 'https://example.com' : 'halaman/berita'"
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white font-mono"
                            :class="[
                                form.link && form.errors.link
                                    ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        />
                    </div>
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        <template v-if="form.type === 'url'">
                            Masukkan URL lengkap termasuk
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">https://</code>
                        </template>
                        <template v-else>
                            Masukkan path tanpa leading slash. Gunakan
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">/</code>
                            untuk Home, atau contoh:
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">halaman/berita</code>,
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">tentang-kami</code>
                        </template>
                    </p>
                    <InputError class="mt-1.5 text-sm flex items-center gap-1" :message="form.errors.link">
                        <template v-slot:default="{ message }">
                            <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            {{ message }}
                        </template>
                    </InputError>
                </div>

                <!-- Parent -->
                <div>
                    <Label for="parent_id" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Parent Menu
                    </Label>
                    <Select v-model="form.parent_id">
                        <SelectTrigger
                            id="parent_id"
                            class="w-full mt-1.5 py-3 px-4 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white data-[placeholder]:text-gray-400 border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500"
                        >
                            <div class="flex items-center gap-2">
                                <Network class="h-5 w-5 text-gray-400 shrink-0" />
                                <SelectValue placeholder="— Root (no parent) —" />
                            </div>
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem :value="null">— Root (no parent) —</SelectItem>
                            <SelectItem v-for="p in parents" :key="p.id" :value="p.id">
                                {{ p.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        Kosongkan jika menu ini adalah menu utama. Urutan tampil bisa diatur di halaman <strong>Reorder</strong>.
                    </p>
                    <InputError class="mt-1.5 text-sm flex items-center gap-1" :message="form.errors.parent_id">
                        <template v-slot:default="{ message }">
                            <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            {{ message }}
                        </template>
                    </InputError>
                </div>

                <!-- Preview -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <Check class="h-5 w-5" />
                        Preview
                    </Label>
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                                <component
                                    :is="MENU_TYPES.find((t) => t.value === form.type)?.icon || FileText"
                                    class="w-5 h-5"
                                />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    {{ form.name || 'Nama menu' }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 font-mono truncate">
                                    {{ targetPreview }}
                                </p>
                                <p v-if="form.parent_id" class="text-xs text-gray-400 dark:text-gray-500">
                                    ↳ child of
                                    <span class="font-medium">
                                        {{ parents.find((p) => p.id === form.parent_id)?.name || '—' }}
                                    </span>
                                </p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 font-medium">
                                {{ form.type }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/menu-items"
                        class="w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center text-center text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition font-medium text-sm"
                    >
                        Cancel
                    </Link>
                    <button
                        type="reset"
                        @click="resetForm"
                        class="cursor-pointer w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center text-center text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition font-medium text-sm"
                    >
                        Reset
                    </button>
                    <Button
                        type="submit"
                        :disabled="form.processing || !isFormValid"
                        class="w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center gap-2 cursor-pointer bg-linear-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none text-sm"
                    >
                        <Save class="w-4 h-4" />
                        {{ form.processing ? 'Updating...' : 'Update Menu Item' }}
                    </Button>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>
* {
    transition: all 0.2s ease;
}

input:focus,
[data-slot="select-trigger"]:focus {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.dark input,
.dark select {
    color-scheme: dark;
}
</style>