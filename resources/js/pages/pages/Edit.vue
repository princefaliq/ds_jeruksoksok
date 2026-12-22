<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { ref, computed, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import Heading from '@/components/Heading.vue';
import CKEditor from '@/components/CKEditor.vue';

import {
    FileText,
    Save,
    ArrowLeft,
    CheckCircle,
    Upload,
    X,
    Type,
    FileType2,
    Layers,
} from '@lucide/vue';

// ============================================
// TYPES
// ============================================
interface Page {
    id: number;
    name: string;
    title: string;
    slug: string;
    content_type: 'editor' | 'pdf' | 'editor_pdf';
    content: string | null;
    pdf_path: string | null;
    pdf_url: string | null;
    pdf_original_name: string | null;
}

const props = defineProps<{
    page: Page;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pages', href: '/admin/pages' },
            { title: 'Edit Page', href: '#' },
        ],
    },
});

const { success, error, confirmAction } = useSweetAlert();

// ============================================
// FORM STATE — diisi dari props.page
// ============================================
const form = useForm({
    _method: 'PUT', // spoofing untuk file upload di Laravel
    name: props.page.name ?? '',
    title: props.page.title ?? '',
    slug: props.page.slug ?? '',
    content_type: props.page.content_type ?? 'editor',
    content: props.page.content ?? '',
    pdf: null as File | null,
});

// ============================================
// SLUG AUTO-GENERATE + EDITABLE
// ============================================
const slugify = (text: string): string => {
    return text
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_-]+/g, '-')
        .replace(/^-+|-+$/g, '');
};

// Cek apakah slug existing beda dari slugify(title)
// Kalau beda, artinya user dulu pernah edit manual → set flag true
const slugManuallyEdited = ref(
    props.page.slug !== slugify(props.page.title)
);

// Auto-generate slug dari title (kalau belum diedit manual)
watch(
    () => form.title,
    (newTitle) => {
        if (!slugManuallyEdited.value) {
            form.slug = slugify(newTitle);
        }
    }
);

// Kalau user edit slug manual, tandai
const onSlugInput = () => {
    slugManuallyEdited.value = true;
    form.slug = slugify(form.slug);
};

// Reset flag kalau slug dikosongkan
watch(
    () => form.slug,
    (val) => {
        if (!val) slugManuallyEdited.value = false;
    }
);

// ============================================
// PDF UPLOAD
// ============================================
const pdfInputRef = ref<HTMLInputElement | null>(null);

// File PDF existing dari server (kalau ada)
const existingPdfName = computed(() => props.page.pdf_original_name ?? null);
const existingPdfUrl = computed(() => props.page.pdf_url ?? null);

// Flag: user mau hapus PDF existing?
const removeExistingPdf = ref(false);

const handlePdfChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];

    if (!file) return;

    if (file.size > 10 * 1024 * 1024) {
        error('Ukuran file PDF maksimal 10MB.');
        target.value = '';
        return;
    }

    if (file.type !== 'application/pdf') {
        error('File harus berformat PDF.');
        target.value = '';
        return;
    }

    form.pdf = file;
    removeExistingPdf.value = false; // batal hapus karena ada file baru
};

const removePdf = () => {
    form.pdf = null;
    if (pdfInputRef.value) {
        pdfInputRef.value.value = '';
    }
};

const removeOldPdf = () => {
    removeExistingPdf.value = true;
    form.pdf = null;
};

const undoRemoveOldPdf = () => {
    removeExistingPdf.value = false;
};

const pdfSize = computed(() => {
    if (!form.pdf) return '';
    const kb = form.pdf.size / 1024;
    return kb > 1024 ? `${(kb / 1024).toFixed(2)} MB` : `${kb.toFixed(0)} KB`;
});

// ============================================
// CONDITIONAL FIELDS
// ============================================
const needsEditor = computed(() =>
    ['editor', 'editor_pdf'].includes(form.content_type)
);

const needsPdf = computed(() =>
    ['pdf', 'editor_pdf'].includes(form.content_type)
);

// Reset field yang tidak perlu kalau type berubah
watch(
    () => form.content_type,
    (newType) => {
        if (!['editor', 'editor_pdf'].includes(newType)) {
            form.content = '';
        }
        if (!['pdf', 'editor_pdf'].includes(newType)) {
            removePdf();
            removeExistingPdf.value = true; // hapus PDF lama juga
        }
    }
);

// ============================================
// VALIDATION
// ============================================
const isFormValid = computed(() => {
    const baseValid =
        form.name.length > 0 &&
        form.title.length > 0 &&
        form.slug.length > 0;

    if (!baseValid) return false;

    // Kalau butuh PDF, harus ada file baru ATAU PDF lama yang tidak dihapus
    if (needsPdf.value) {
        const hasNewPdf = !!form.pdf;
        const hasOldPdf = !!existingPdfName.value && !removeExistingPdf.value;
        if (!hasNewPdf && !hasOldPdf) return false;
    }

    return true;
});

// ============================================
// SUBMIT
// ============================================
const submit = () => {
    form.post(`/admin/pages/${props.page.id}`, {
        forceFormData: true, // karena ada file upload + method spoofing
        onSuccess: () => {
            success('Page updated successfully!');
            router.visit('/admin/pages');
        },
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) error(firstError as string);
        },
    });
};

const handleSubmit = () => {
    confirmAction('Update', 'Are you sure you want to update this page?', () => {
        submit();
    });
};

const resetForm = () => {
    form.name = props.page.name ?? '';
    form.title = props.page.title ?? '';
    form.slug = props.page.slug ?? '';
    form.content_type = props.page.content_type ?? 'editor';
    form.content = props.page.content ?? '';
    form.pdf = null;
    form.clearErrors();

    slugManuallyEdited.value =
        props.page.slug !== slugify(props.page.title);

    removeExistingPdf.value = false;

    if (pdfInputRef.value) pdfInputRef.value.value = '';
};
</script>

<template>
    <Head :title="`Edit Page: ${page.title}`" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Edit Page
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Update page information
                </p>
            </div>

            <Link
                href="/admin/pages"
                class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Back to Pages
            </Link>
        </div>

        <!-- Form Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading
                variant="small"
                title="Page Information"
                description="Update the page details below"
                class="mb-6"
            />

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Baris 1: Name & Title -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                    <!-- Name -->
                    <div>
                        <Label for="name" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Name <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <Type class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="name"
                                v-model="form.name"
                                type="text"
                                placeholder="Misal: About Us Page"
                                required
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
                        <InputError class="mt-1.5 text-sm" :message="form.errors.name" />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Nama internal untuk identifikasi, tidak tampil di frontend.
                        </p>
                    </div>

                    <!-- Title -->
                    <div>
                        <Label for="title" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Title <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <FileText class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="title"
                                v-model="form.title"
                                type="text"
                                placeholder="Misal: About Us"
                                required
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                :class="[
                                    form.errors.title
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                            <div v-if="form.title && !form.errors.title" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <CheckCircle class="h-5 w-5 text-green-500" />
                            </div>
                        </div>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.title" />
                    </div>
                </div>

                <!-- Baris 2: Slug -->
                <div>
                    <Label for="slug" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Slug <span class="text-red-500">*</span>
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <Link2 class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                        </div>
                        <Input
                            id="slug"
                            v-model="form.slug"
                            type="text"
                            placeholder="about-us"
                            required
                            @input="onSlugInput"
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[
                                form.errors.slug
                                    ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        />
                    </div>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.slug" />
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        URL: <span class="font-mono">/{{ form.slug || 'slug' }}</span>
                    </p>
                </div>

                <!-- Baris 3: Content Type -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Content Type <span class="text-red-500">*</span>
                    </Label>
                    <div class="grid grid-cols-3 gap-3 mt-1.5">
                        <!-- Editor -->
                        <label
                            class="flex flex-col items-center gap-2 p-3 border-2 rounded-xl cursor-pointer transition-all hover:scale-[1.02]"
                            :class="[
                                form.content_type === 'editor'
                                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        >
                            <input type="radio" value="editor" v-model="form.content_type" class="sr-only" />
                            <FileText class="w-5 h-5" :class="form.content_type === 'editor' ? 'text-blue-500' : 'text-gray-400'" />
                            <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Editor</span>
                        </label>

                        <!-- PDF -->
                        <label
                            class="flex flex-col items-center gap-2 p-3 border-2 rounded-xl cursor-pointer transition-all hover:scale-[1.02]"
                            :class="[
                                form.content_type === 'pdf'
                                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        >
                            <input type="radio" value="pdf" v-model="form.content_type" class="sr-only" />
                            <FileType2 class="w-5 h-5" :class="form.content_type === 'pdf' ? 'text-blue-500' : 'text-gray-400'" />
                            <span class="text-xs font-medium text-gray-700 dark:text-gray-300">PDF</span>
                        </label>

                        <!-- Editor + PDF -->
                        <label
                            class="flex flex-col items-center gap-2 p-3 border-2 rounded-xl cursor-pointer transition-all hover:scale-[1.02]"
                            :class="[
                                form.content_type === 'editor_pdf'
                                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        >
                            <input type="radio" value="editor_pdf" v-model="form.content_type" class="sr-only" />
                            <Layers class="w-5 h-5" :class="form.content_type === 'editor_pdf' ? 'text-blue-500' : 'text-gray-400'" />
                            <span class="text-xs font-medium text-gray-700 dark:text-gray-300 text-center leading-tight">
                                Editor + PDF
                            </span>
                        </label>
                    </div>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.content_type" />
                </div>

                <!-- ==================== EDITOR SECTION ==================== -->
                <div v-if="needsEditor" class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-2">
                        <FileText class="h-5 w-5" />
                        Content
                    </Label>
                    <CKEditor
                        v-model="form.content"
                        placeholder="Tulis konten halaman di sini..."
                    />
                    <InputError class="mt-1.5 text-sm" :message="form.errors.content" />
                </div>

                <!-- ==================== PDF SECTION ==================== -->
                <div v-if="needsPdf" class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-2">
                        <FileType2 class="h-5 w-5" />
                        PDF File <span class="text-red-500">*</span>
                    </Label>

                    <!-- ===== Ada PDF lama & belum dihapus & belum ada file baru ===== -->
                    <div
                        v-if="existingPdfName && !removeExistingPdf && !form.pdf"
                        class="flex items-center justify-between p-4 border-2 border-blue-500 bg-blue-50 dark:bg-blue-900/20 rounded-xl"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-red-500 flex items-center justify-center">
                                <FileType2 class="w-5 h-5 text-white" />
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ existingPdfName }}
                                </span>
                                <a
                                    v-if="existingPdfUrl"
                                    :href="existingPdfUrl"
                                    target="_blank"
                                    class="text-xs text-blue-600 dark:text-blue-400 hover:underline"
                                >
                                    Lihat PDF saat ini
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center gap-1">
                            <!-- Tombol ganti = trigger file input -->
                            <button
                                type="button"
                                @click="pdfInputRef?.click()"
                                class="px-3 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition cursor-pointer"
                            >
                                Ganti
                            </button>
                            <button
                                type="button"
                                @click="removeOldPdf"
                                class="p-2 text-red-600 hover:bg-red-100 dark:hover:bg-red-900/30 rounded-lg transition cursor-pointer"
                            >
                                <X class="w-4 h-4" />
                            </button>
                        </div>
                    </div>

                    <!-- ===== PDF lama dihapus (belum ada file baru) ===== -->
                    <div
                        v-else-if="existingPdfName && removeExistingPdf && !form.pdf"
                        class="flex items-center justify-between p-4 border-2 border-red-300 dark:border-red-700 bg-red-50 dark:bg-red-900/20 rounded-xl"
                    >
                        <div class="flex items-center gap-3">
                            <X class="w-5 h-5 text-red-500" />
                            <span class="text-sm text-red-700 dark:text-red-300">
                                PDF lama akan dihapus. Upload PDF baru atau batalkan.
                            </span>
                        </div>
                        <button
                            type="button"
                            @click="undoRemoveOldPdf"
                            class="px-3 py-1.5 text-xs font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition cursor-pointer"
                        >
                            Batalkan
                        </button>
                    </div>

                    <!-- ===== File baru dipilih ===== -->
                    <div
                        v-else-if="form.pdf"
                        class="flex items-center justify-between p-4 border-2 border-green-500 bg-green-50 dark:bg-green-900/20 rounded-xl"
                    >
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-red-500 flex items-center justify-center">
                                <FileType2 class="w-5 h-5 text-white" />
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ form.pdf.name }}
                                </span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ pdfSize }} • File baru
                                </span>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="removePdf"
                            class="p-2 text-red-600 hover:bg-red-100 dark:hover:bg-red-900/30 rounded-lg transition cursor-pointer"
                        >
                            <X class="w-4 h-4" />
                        </button>
                    </div>

                    <!-- ===== Belum ada file sama sekali (upload baru) ===== -->
                    <div v-else>
                        <label
                            class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer transition hover:border-blue-400 hover:bg-blue-50/50 dark:hover:bg-blue-900/10"
                            :class="[
                                form.errors.pdf
                                    ? 'border-red-500'
                                    : 'border-gray-300 dark:border-gray-600'
                            ]"
                        >
                            <input
                                ref="pdfInputRef"
                                type="file"
                                accept="application/pdf"
                                class="sr-only"
                                @change="handlePdfChange"
                            />
                            <Upload class="w-8 h-8 text-gray-400 mb-2" />
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Klik untuk upload PDF
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Maksimal 10MB
                            </span>
                        </label>
                    </div>

                    <!-- Hidden input untuk tombol "Ganti" -->
                    <input
                        v-if="existingPdfName && !removeExistingPdf && !form.pdf"
                        ref="pdfInputRef"
                        type="file"
                        accept="application/pdf"
                        class="sr-only"
                        @change="handlePdfChange"
                    />

                    <InputError class="mt-1.5 text-sm" :message="form.errors.pdf" />
                </div>

                <!-- ==================== ACTION BUTTONS ==================== -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/pages"
                        class="w-full sm:w-auto px-6 py-2.5 text-center text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition font-medium text-sm"
                    >
                        Cancel
                    </Link>
                    <button
                        type="button"
                        @click="resetForm"
                        class="cursor-pointer w-full sm:w-auto px-6 py-2.5 text-center text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition font-medium text-sm"
                    >
                        Reset
                    </button>
                    <Button
                        type="submit"
                        :disabled="form.processing || !isFormValid"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 cursor-pointer bg-linear-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none text-sm h-auto"
                    >
                        <Save class="w-4 h-4" />
                        {{ form.processing ? 'Updating...' : 'Update Page' }}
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

input:focus {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.dark input {
    color-scheme: dark;
}

.ck-editor__editable_inline {
    min-height: 400px;
    padding: 1rem 1.5rem;
}

.ck.ck-toolbar {
    border-radius: 0.75rem 0.75rem 0 0;
    border-color: rgb(229 231 235);
}

.dark .ck.ck-toolbar {
    border-color: rgb(75 85 99);
    background: rgb(31 41 55);
}

.ck.ck-editor__main > .ck-editor__editable {
    border-radius: 0 0 0.75rem 0.75rem;
    border-color: rgb(229 231 235);
}

.dark .ck.ck-editor__main > .ck-editor__editable {
    border-color: rgb(75 85 99);
}

.ck-editor__editable_inline .ck-placeholder::before {
    color: rgb(156 163 175);
}

.dark .ck.ck-editor__main > .ck-editor__editable {
    background: rgb(17 24 39);
    color: rgb(243 244 246);
}

.dark .ck.ck-toolbar {
    background: rgb(31 41 55);
}
</style>
