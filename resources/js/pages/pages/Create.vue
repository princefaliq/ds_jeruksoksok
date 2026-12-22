<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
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
    Upload,
    X,
    Type,
    FileType2,
    Layers,
} from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pages', href: '/admin/pages' },
            { title: 'Create New Page', href: '/admin/pages/create' },
        ],
    },
});

const { success, error, confirmAction } = useSweetAlert();

// ============================================
// TYPES
// ============================================
type PdfItem = {
    keterangan: string;
    file: File | null;
    existing_file: string | null;
    size: number | null;
};

// ============================================
// FORM STATE
// NOTE: slug TIDAK ada di sini — dibuat otomatis di backend
// ============================================
const form = useForm({
    name: '',
    title: '',
    content_type: 'editor' as 'editor' | 'pdf' | 'editor_pdf',
    content: '',
    pdfs: [] as PdfItem[],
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

// Reset field yang tidak perlu kalau content_type berubah
watch(
    () => form.content_type,
    (newType) => {
        if (!['editor', 'editor_pdf'].includes(newType)) {
            form.content = '';
        }
        if (!['pdf', 'editor_pdf'].includes(newType)) {
            form.pdfs = [];
        }
    }
);

// ============================================
// PDF MANAGEMENT
// ============================================
const addPdfRow = () => {
    form.pdfs.push({
        keterangan: '',
        file: null,
        existing_file: null,
        size: null,
    });
};

const removePdfRow = (index: number) => {
    form.pdfs.splice(index, 1);
};

const handlePdfFile = (index: number, event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    if (!file) return;

    // Validasi MIME
    if (file.type !== 'application/pdf') {
        error('File harus berformat PDF.');
        target.value = '';
        return;
    }

    // Validasi ukuran max 20MB
    if (file.size > 20 * 1024 * 1024) {
        error('Ukuran PDF maksimal 20MB.');
        target.value = '';
        return;
    }

    form.pdfs[index].file = file;
    form.pdfs[index].size = file.size;
};

const clearPdfFile = (index: number) => {
    form.pdfs[index].file = null;
    form.pdfs[index].existing_file = null;
    form.pdfs[index].size = null;
};

const formatSize = (bytes: number | null): string => {
    if (!bytes) return '';
    const kb = bytes / 1024;
    return kb > 1024 ? `${(kb / 1024).toFixed(2)} MB` : `${kb.toFixed(0)} KB`;
};

// ============================================
// VALIDATION
// ============================================
const isFormValid = computed(() => {
    // Base: name & title wajib (slug dibuat backend)
    if (!form.name || !form.title) return false;

    // Kalau butuh PDF, minimal 1 PDF & semua harus lengkap
    if (needsPdf.value) {
        if (form.pdfs.length === 0) return false;

        for (const pdf of form.pdfs) {
            if (!pdf.keterangan) return false;
            if (!pdf.file && !pdf.existing_file) return false;
        }
    }

    return true;
});

// ============================================
// SUBMIT
// ============================================
const submit = () => {
    form.post('/admin/pages', {
        forceFormData: true, // karena ada file upload
        onSuccess: () => {
            success('Page created successfully!');
            router.visit('/admin/pages');
        },
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) error(firstError as string);
        },
    });
};

const handleSubmit = () => {
    confirmAction('Simpan', 'Are you sure you want to create this page?', () => {
        submit();
    });
};

const resetForm = () => {
    form.reset();
    form.clearErrors();
    form.pdfs = [];

    // Reset semua input file di DOM
    document
        .querySelectorAll<HTMLInputElement>('input[type="file"]')
        .forEach((input) => (input.value = ''));
};
</script>

<template>
    <Head title="Create New Page" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Create New Page
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Add a new page to your application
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

        <!-- Form Card -->
        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8"
        >
            <Heading
                variant="small"
                title="Page Information"
                description="Fill in the page details below"
                class="mb-6"
            />

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Name & Title -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                    <!-- Name -->
                    <div>
                        <Label
                            for="name"
                            class="text-sm font-medium text-gray-700 dark:text-gray-300"
                        >
                            Name <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div
                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                            >
                                <Type
                                    class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition"
                                />
                            </div>
                            <Input
                                id="name"
                                v-model="form.name"
                                type="text"
                                placeholder="Misal: About Us Page"
                                required
                                autofocus
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                :class="[
                                    form.errors.name
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500',
                                ]"
                            />
                        </div>
                        <InputError
                            class="mt-1.5 text-sm"
                            :message="form.errors.name"
                        />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Nama internal untuk identifikasi, tidak tampil di
                            frontend.
                        </p>
                    </div>

                    <!-- Title -->
                    <div>
                        <Label
                            for="title"
                            class="text-sm font-medium text-gray-700 dark:text-gray-300"
                        >
                            Title <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div
                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                            >
                                <FileText
                                    class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition"
                                />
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
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500',
                                ]"
                            />
                        </div>
                        <InputError
                            class="mt-1.5 text-sm"
                            :message="form.errors.title"
                        />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Slug URL akan dibuat otomatis dari title ini.
                        </p>
                    </div>
                </div>

                <!-- Content Type -->
                <div>
                    <Label
                        class="text-sm font-medium text-gray-700 dark:text-gray-300"
                    >
                        Content Type <span class="text-red-500">*</span>
                    </Label>
                    <div class="grid grid-cols-3 gap-3 mt-1.5">
                        <!-- Editor -->
                        <label
                            class="flex flex-col items-center gap-2 p-3 border-2 rounded-xl cursor-pointer transition-all hover:scale-[1.02]"
                            :class="[
                                form.content_type === 'editor'
                                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500',
                            ]"
                        >
                            <input
                                type="radio"
                                value="editor"
                                v-model="form.content_type"
                                class="sr-only"
                            />
                            <FileText
                                class="w-5 h-5"
                                :class="
                                    form.content_type === 'editor'
                                        ? 'text-blue-500'
                                        : 'text-gray-400'
                                "
                            />
                            <span
                                class="text-xs font-medium text-gray-700 dark:text-gray-300"
                            >
                                Editor
                            </span>
                        </label>

                        <!-- PDF -->
                        <label
                            class="flex flex-col items-center gap-2 p-3 border-2 rounded-xl cursor-pointer transition-all hover:scale-[1.02]"
                            :class="[
                                form.content_type === 'pdf'
                                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500',
                            ]"
                        >
                            <input
                                type="radio"
                                value="pdf"
                                v-model="form.content_type"
                                class="sr-only"
                            />
                            <FileType2
                                class="w-5 h-5"
                                :class="
                                    form.content_type === 'pdf'
                                        ? 'text-blue-500'
                                        : 'text-gray-400'
                                "
                            />
                            <span
                                class="text-xs font-medium text-gray-700 dark:text-gray-300"
                            >
                                PDF
                            </span>
                        </label>

                        <!-- Editor + PDF -->
                        <label
                            class="flex flex-col items-center gap-2 p-3 border-2 rounded-xl cursor-pointer transition-all hover:scale-[1.02]"
                            :class="[
                                form.content_type === 'editor_pdf'
                                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500',
                            ]"
                        >
                            <input
                                type="radio"
                                value="editor_pdf"
                                v-model="form.content_type"
                                class="sr-only"
                            />
                            <Layers
                                class="w-5 h-5"
                                :class="
                                    form.content_type === 'editor_pdf'
                                        ? 'text-blue-500'
                                        : 'text-gray-400'
                                "
                            />
                            <span
                                class="text-xs font-medium text-gray-700 dark:text-gray-300 text-center leading-tight"
                            >
                                Editor + PDF
                            </span>
                        </label>
                    </div>
                    <InputError
                        class="mt-1.5 text-sm"
                        :message="form.errors.content_type"
                    />
                </div>

                <!-- ==================== EDITOR SECTION ==================== -->
                <div
                    v-if="needsEditor"
                    class="pt-6 border-t border-gray-200 dark:border-gray-700"
                >
                    <Label
                        class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-2"
                    >
                        <FileText class="h-5 w-5" />
                        Content
                    </Label>
                    <CKEditor
                        v-model="form.content"
                        placeholder="Tulis konten halaman di sini..."
                    />
                    <InputError
                        class="mt-1.5 text-sm"
                        :message="form.errors.content"
                    />
                </div>

                <!-- ==================== PDF SECTION ==================== -->
                <div
                    v-if="needsPdf"
                    class="pt-6 border-t border-gray-200 dark:border-gray-700"
                >
                    <div class="flex items-center justify-between mb-3">
                        <Label
                            class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2"
                        >
                            <FileType2 class="h-5 w-5" />
                            PDF Files <span class="text-red-500">*</span>
                        </Label>
                        <Button
                            type="button"
                            @click="addPdfRow"
                            class="text-sm px-4 py-2 cursor-pointer bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition"
                        >
                            + Tambah PDF
                        </Button>
                    </div>

                    <!-- Empty state -->
                    <div
                        v-if="form.pdfs.length === 0"
                        class="text-sm text-gray-500 dark:text-gray-400 italic p-6 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl text-center"
                    >
                        Belum ada PDF. Klik "Tambah PDF" untuk menambahkan.
                    </div>

                    <!-- List PDF -->
                    <div v-else class="space-y-3">
                        <div
                            v-for="(pdf, index) in form.pdfs"
                            :key="index"
                            class="p-4 border-2 border-gray-200 dark:border-gray-600 rounded-xl space-y-3 bg-gray-50 dark:bg-gray-900/40"
                        >
                            <!-- Header row + remove -->
                            <div class="flex items-center justify-between">
                                <span
                                    class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide"
                                >
                                    PDF #{{ index + 1 }}
                                </span>
                                <button
                                    type="button"
                                    @click="removePdfRow(index)"
                                    class="cursor-pointer text-xs text-red-600 hover:text-red-700 dark:hover:text-red-400 font-medium inline-flex items-center gap-1"
                                >
                                    <X class="w-3.5 h-3.5" />
                                    Hapus PDF ini
                                </button>
                            </div>

                            <!-- Keterangan -->
                            <div>
                                <Label class="text-xs font-medium text-gray-600 dark:text-gray-400">
                                    Keterangan
                                </Label>
                                <Input
                                    v-model="pdf.keterangan"
                                    type="text"
                                    placeholder="Misal: Sistematika LAKIP 2018"
                                    class="mt-1"
                                />
                                <InputError
                                    class="mt-1 text-sm"
                                    :message="
                                        form.errors[
                                            `pdfs.${index}.keterangan`
                                        ]
                                    "
                                />
                            </div>

                            <!-- File -->
                            <div>
                                <Label class="text-xs font-medium text-gray-600 dark:text-gray-400">
                                    File PDF
                                </Label>

                                <!-- Sudah ada file -->
                                <div
                                    v-if="pdf.file || pdf.existing_file"
                                    class="flex items-center justify-between p-3 mt-1 bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-500 rounded-lg"
                                >
                                    <div class="flex items-center gap-2 min-w-0">
                                        <FileType2
                                            class="w-4 h-4 text-blue-500 shrink-0"
                                        />
                                        <div class="min-w-0">
                                            <p
                                                class="text-xs font-medium text-gray-900 dark:text-white truncate"
                                            >
                                                {{
                                                    pdf.file?.name ??
                                                    pdf.existing_file
                                                        ?.split('/')
                                                        .pop()
                                                }}
                                            </p>
                                            <p
                                                v-if="pdf.size"
                                                class="text-[10px] text-gray-500 dark:text-gray-400"
                                            >
                                                {{ formatSize(pdf.size) }}
                                            </p>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        @click="clearPdfFile(index)"
                                        class="p-1 text-red-600 hover:bg-red-100 dark:hover:bg-red-900/30 rounded transition cursor-pointer"
                                    >
                                        <X class="w-4 h-4" />
                                    </button>
                                </div>

                                <!-- Belum ada file -->
                                <label
                                    v-else
                                    class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer mt-1 hover:border-blue-400 hover:bg-blue-50/50 dark:hover:bg-blue-900/10 transition"
                                >
                                    <input
                                        type="file"
                                        accept="application/pdf"
                                        class="sr-only"
                                        @change="(e) => handlePdfFile(index, e)"
                                    />
                                    <Upload
                                        class="w-5 h-5 text-gray-400 mb-1"
                                    />
                                    <span
                                        class="text-xs text-gray-600 dark:text-gray-300"
                                    >
                                        Klik untuk upload PDF
                                    </span>
                                    <span
                                        class="text-[10px] text-gray-400 dark:text-gray-500 mt-0.5"
                                    >
                                        Maksimal 20MB
                                    </span>
                                </label>

                                <InputError
                                    class="mt-1 text-sm"
                                    :message="form.errors[`pdfs.${index}.file`]"
                                />
                            </div>
                        </div>
                    </div>

                    <InputError class="mt-1.5 text-sm" :message="form.errors.pdfs" />
                </div>

                <!-- ==================== ACTION BUTTONS ==================== -->
                <div
                    class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700"
                >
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
                        {{ form.processing ? 'Creating...' : 'Create Page' }}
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