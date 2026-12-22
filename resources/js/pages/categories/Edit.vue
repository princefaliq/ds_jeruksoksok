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
    ArrowLeft, Save, Tag, Network, FolderTree, Check,
    CheckCircle, Link2,
} from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Categories', href: '/admin/categories' },
            { title: 'Edit Category', href: '#' },
        ],
    },
});

const props = defineProps<{
    category: {
        id: number;
        name: string;
        slug: string;
        parent_id: number | null;
    };
    parents: Array<{ id: number; name: string }>;
}>();

const { success, error, confirmAction } = useSweetAlert();

// Form state — diisi dari props
const form = useForm({
    name: props.category.name,
    parent_id: props.category.parent_id,
});

// ==== Validasi ====
const isFormValid = computed(() => form.name.trim().length > 0);

// ==== Deteksi perubahan ====
const isDirty = computed(
    () =>
        form.name !== props.category.name ||
        form.parent_id !== props.category.parent_id,
);

// ==== Preview slug ====
const previewSlug = computed(() => {
    // Kalau nama tidak berubah, tampilkan slug asli dari DB
    if (form.name === props.category.name) {
        return props.category.slug;
    }
    // Kalau nama berubah, tampilkan preview slug baru
    return (
        form.name
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_]+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '') || 'slug-otomatis'
    );
});

const parentName = computed(() => {
    if (!form.parent_id) return null;
    return props.parents.find((p) => p.id === form.parent_id)?.name ?? null;
});

// ==== Submit ====
const submit = () => {
    form.put(`/admin/categories/${props.category.id}`, {
        onSuccess: () => {
            success('Category updated successfully!');
        },
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) error(firstError as string);
        },
    });
};

const handleSubmit = () => {
    if (!isDirty.value) {
        error('Tidak ada perubahan untuk disimpan.');
        return;
    }
    confirmAction('Simpan', `Update kategori "${form.name}"?`, () => submit());
};

const resetForm = () => {
    form.name = props.category.name;
    form.parent_id = props.category.parent_id;
    form.clearErrors();
};
</script>

<template>
    <Head :title="`Edit Category: ${props.category.name}`" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Edit Category
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Perbarui informasi kategori
                </p>
            </div>

            <Link
                href="/admin/categories"
                class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Back to Categories
            </Link>
        </div>

        <!-- Form Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading
                variant="small"
                title="Category Information"
                description="Perbarui detail kategori di bawah ini"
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
                            placeholder="Teknologi"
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
                        Nama yang tampil di daftar kategori.
                        <template v-if="form.name !== props.category.name">
                            Slug akan diperbarui otomatis dari nama baru.
                        </template>
                        <template v-else>
                            Slug tetap: <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">{{ props.category.slug }}</code>
                        </template>
                    </p>
                    <InputError class="mt-1.5 text-sm flex items-center gap-1" :message="form.errors.name">
                        <template v-slot:default="{ message }">
                            <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            {{ message }}
                        </template>
                    </InputError>
                </div>

                <!-- Parent -->
                <div>
                    <Label for="parent_id" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Parent Category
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
                        Kosongkan jika ini kategori utama (root).
                        Diri sendiri & turunan sudah otomatis dikecualikan.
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
                            <div class="w-10 h-10 rounded-full bg-purple-500 flex items-center justify-center text-white">
                                <FolderTree class="w-5 h-5" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    {{ form.name || 'Nama kategori' }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 font-mono truncate flex items-center gap-1">
                                    <Link2 class="w-3 h-3" />
                                    /kategori/{{ previewSlug }}
                                </p>
                                <p v-if="parentName" class="text-xs text-gray-400 dark:text-gray-500">
                                    ↳ child of
                                    <span class="font-medium">{{ parentName }}</span>
                                </p>
                                <p v-else class="text-xs text-gray-400 dark:text-gray-500">
                                    Kategori utama (root)
                                </p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 font-medium">
                                Category
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/categories"
                        class="w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center text-center text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition font-medium text-sm"
                    >
                        Cancel
                    </Link>
                    <button
                        type="button"
                        @click="resetForm"
                        :disabled="!isDirty"
                        class="cursor-pointer w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center text-center text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition font-medium text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        Reset
                    </button>
                    <Button
                        type="submit"
                        :disabled="form.processing || !isFormValid || !isDirty"
                        class="w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center gap-2 cursor-pointer bg-linear-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none text-sm"
                    >
                        <Save class="w-4 h-4" />
                        {{ form.processing ? 'Updating...' : 'Update Category' }}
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