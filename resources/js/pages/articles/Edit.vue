<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { computed, nextTick, ref } from 'vue';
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
import CKEditor from '@/components/CKEditor.vue';
import {
    ArrowLeft, Save, FileText, FolderTree, Tag as TagIcon,
    Check, CheckCircle, Image as ImageIcon, X, Star,
    Eye, EyeOff, Calendar, Upload, Crop, RotateCw,
    Plus, Loader2, Type,
} from '@lucide/vue';
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Articles', href: '/admin/articles' },
            { title: 'Edit Article', href: '#' },
        ],
    },
});

const props = defineProps<{
    article: {
        id: number;
        title: string;
        slug: string;
        category_id: number | null;
        tags: number[];
        content: string;
        thumbnail_url: string | null;
        og_image_url: string | null;
        figcaption: string | null;
        status: 'draft' | 'published';
        published_at: string | null;
        is_featured: boolean;
    };
    categories: Array<{ id: number; name: string }>;
    tags: Array<{ id: number; name: string }>;
}>();

const { success, error, confirmAction } = useSweetAlert();

// ============================================
// FORM STATE
// ============================================
const form = useForm({
    _method: 'PUT',
    title: props.article.title,
    category_id: props.article.category_id,
    tags: [...props.article.tags],
    content: props.article.content,
    thumbnail: null as File | null,
    figcaption: props.article.figcaption ?? '',
    status: props.article.status,
    published_at: props.article.published_at ?? '',
    is_featured: props.article.is_featured,
    remove_thumbnail: false, // flag hapus thumbnail existing
});

// ============================================
// LOCAL LISTS
// ============================================
const localCategories = ref([...props.categories]);
const localTags = ref([...props.tags]);

// ============================================
// CSRF HELPER
// ============================================
const getCsrfToken = (): string => {
    const meta = document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement | null;
    return meta?.content || '';
};

// ============================================
// QUICK-ADD CATEGORY
// ============================================
const showNewCategory = ref(false);
const newCategoryName = ref('');
const savingCategory = ref(false);

const submitNewCategory = async () => {
    const name = newCategoryName.value.trim();
    if (!name) return;

    savingCategory.value = true;

    try {
        const res = await fetch('/admin/categories/quick', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ name }),
        });

        const data = await res.json();

        if (!res.ok) {
            throw new Error(data.message || data.errors?.name?.[0] || 'Gagal menambah kategori.');
        }

        const exists = localCategories.value.find((c) => c.id === data.id);
        if (!exists) {
            localCategories.value.push({ id: data.id, name: data.name });
        }

        form.category_id = data.id;
        success(data.message || 'Kategori berhasil dibuat!');

        newCategoryName.value = '';
        showNewCategory.value = false;
    } catch (e: any) {
        error(e.message || 'Terjadi kesalahan.');
    } finally {
        savingCategory.value = false;
    }
};

const cancelNewCategory = () => {
    newCategoryName.value = '';
    showNewCategory.value = false;
};

// ============================================
// QUICK-ADD TAG
// ============================================
const showNewTag = ref(false);
const newTagName = ref('');
const savingTag = ref(false);

const submitNewTag = async () => {
    const name = newTagName.value.trim();
    if (!name) return;

    savingTag.value = true;

    try {
        const res = await fetch('/admin/tags/quick', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ name }),
        });

        const data = await res.json();

        if (!res.ok) {
            throw new Error(data.message || data.errors?.name?.[0] || 'Gagal menambah tag.');
        }

        const exists = localTags.value.find((t) => t.id === data.id);
        if (!exists) {
            localTags.value.push({ id: data.id, name: data.name });
        }

        if (!form.tags.includes(data.id)) {
            form.tags.push(data.id);
        }

        success(data.message || 'Tag berhasil dibuat!');

        newTagName.value = '';
        showNewTag.value = false;
    } catch (e: any) {
        error(e.message || 'Terjadi kesalahan.');
    } finally {
        savingTag.value = false;
    }
};

const cancelNewTag = () => {
    newTagName.value = '';
    showNewTag.value = false;
};

// ============================================
// THUMBNAIL + CROP
// ============================================
const originalImage = ref<string | null>(null);
const croppedPreview = ref<string | null>(props.article.thumbnail_url);
const showCropperModal = ref(false);
const cropImageEl = ref<HTMLImageElement | null>(null);
let cropperInstance: Cropper | null = null;

const handleThumbnail = (e: Event) => {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = (ev) => {
        originalImage.value = ev.target?.result as string;
        nextTick(() => openCropper());
    };
    reader.readAsDataURL(file);

    (e.target as HTMLInputElement).value = '';
};

const openCropper = () => {
    showCropperModal.value = true;
    nextTick(() => {
        if (!cropImageEl.value || !originalImage.value) return;

        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }

        cropperInstance = new Cropper(cropImageEl.value, {
            aspectRatio: 16 / 9,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 0.9,
            responsive: true,
            background: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: false,
        });
    });
};

const applyCrop = () => {
    if (!cropperInstance) return;

    const canvas = cropperInstance.getCroppedCanvas({
        width: 1280,
        height: 720,
        imageSmoothingQuality: 'high',
    });

    canvas.toBlob(
        (blob) => {
            if (!blob) return;

            const file = new File([blob], 'thumbnail.jpg', {
                type: 'image/jpeg',
                lastModified: Date.now(),
            });

            form.thumbnail = file;
            form.remove_thumbnail = false;
            croppedPreview.value = URL.createObjectURL(blob);

            closeCropper();
        },
        'image/jpeg',
        0.9,
    );
};

const closeCropper = () => {
    if (cropperInstance) {
        cropperInstance.destroy();
        cropperInstance = null;
    }
    showCropperModal.value = false;
};

const rotateCrop = () => {
    if (cropperInstance) cropperInstance.rotate(90);
};

const resetCrop = () => {
    if (cropperInstance) cropperInstance.reset();
};

const cancelCrop = () => {
    closeCropper();
    originalImage.value = null;
};

// ============================================
// BACKDROP CLICK GUARD (biar modal tidak tertutup saat drag)
// ============================================
const backdropMouseDownTarget = ref<EventTarget | null>(null);

const onBackdropMouseDown = (e: MouseEvent) => {
    backdropMouseDownTarget.value = e.target;
};

const onBackdropMouseUp = (e: MouseEvent) => {
    if (
        e.target === e.currentTarget &&
        backdropMouseDownTarget.value === e.currentTarget
    ) {
        cancelCrop();
    }
    backdropMouseDownTarget.value = null;
};

const editCrop = () => {
    if (!croppedPreview.value) return;
    originalImage.value = croppedPreview.value;
    nextTick(() => openCropper());
};

const removeThumbnail = () => {
    form.thumbnail = null;
    form.remove_thumbnail = true; // tandai hapus di server
    croppedPreview.value = null;
    originalImage.value = null;
};

// ============================================
// TAGS MULTI-SELECT
// ============================================
const toggleTag = (tagId: number) => {
    const idx = form.tags.indexOf(tagId);
    if (idx > -1) {
        form.tags.splice(idx, 1);
    } else {
        form.tags.push(tagId);
    }
};

const isTagSelected = (tagId: number) => form.tags.includes(tagId);

// ============================================
// STATUS
// ============================================
const statusOptions = [
    { value: 'draft',     label: 'Draft',     desc: 'Simpan sebagai draft' },
    { value: 'published', label: 'Published', desc: 'Langsung terbitkan' },
] as const;

// ============================================
// DIRTY CHECK
// ============================================
const isDirty = computed(() => {
    if (form.title !== props.article.title) return true;
    if (form.category_id !== props.article.category_id) return true;
    if (form.content !== props.article.content) return true;
    if (form.status !== props.article.status) return true;
    if (form.is_featured !== props.article.is_featured) return true;
    if ((form.published_at || '') !== (props.article.published_at || '')) return true;
    if ((form.figcaption || '') !== (props.article.figcaption || '')) return true;

    const orig = [...props.article.tags].sort().join(',');
    const current = [...form.tags].sort().join(',');
    if (orig !== current) return true;

    if (form.thumbnail) return true;
    if (form.remove_thumbnail) return true;

    return false;
});

// ============================================
// VALIDATION
// ============================================
const isFormValid = computed(() => {
    return form.title.trim().length > 0 && form.content.trim().length > 0;
});

// ============================================
// PREVIEW
// ============================================
const categoryName = computed(() => {
    if (!form.category_id) return null;
    return localCategories.value.find((c) => c.id === form.category_id)?.name ?? null;
});

const selectedTags = computed(() =>
    localTags.value.filter((t) => form.tags.includes(t.id)),
);

// ============================================
// SUBMIT
// ============================================
const submit = () => {
    form.post(`/admin/articles/${props.article.id}`, {
        forceFormData: true,
        onSuccess: () => {
            success('Article updated successfully!');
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
    confirmAction('Simpan', `Update artikel "${form.title}"?`, () => submit());
};

const resetForm = () => {
    form.title = props.article.title;
    form.category_id = props.article.category_id;
    form.tags = [...props.article.tags];
    form.content = props.article.content;
    form.thumbnail = null;
    form.figcaption = props.article.figcaption ?? '';
    form.status = props.article.status;
    form.published_at = props.article.published_at ?? '';
    form.is_featured = props.article.is_featured;
    form.remove_thumbnail = false;
    croppedPreview.value = props.article.thumbnail_url;
    originalImage.value = null;
    form.clearErrors();
    cancelNewCategory();
    cancelNewTag();
};
</script>

<template>
    <Head :title="`Edit Article: ${props.article.title}`" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Edit Article
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Perbarui informasi artikel
                </p>
            </div>

            <Link
                href="/admin/articles"
                class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition w-full sm:w-auto"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Back to Articles
            </Link>
        </div>

        <!-- Form Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading
                variant="small"
                title="Article Information"
                description="Perbarui detail artikel di bawah ini"
                class="mb-6"
            />

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Grid: Title + Category -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6 items-start">
                    <!-- Title -->
                    <div>
                        <Label for="title" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Title <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <FileText class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="title"
                                v-model="form.title"
                                type="text"
                                placeholder="Judul artikel yang menarik"
                                autofocus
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
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            <template v-if="form.title !== props.article.title">
                                Slug akan diperbarui otomatis dari judul baru.
                            </template>
                            <template v-else>
                                Slug tetap: <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">{{ props.article.slug }}</code>
                            </template>
                        </p>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.title" />
                    </div>

                    <!-- Category -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <Label for="category_id" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Category
                            </Label>
                            <button
                                v-if="!showNewCategory"
                                type="button"
                                @click="showNewCategory = true"
                                class="cursor-pointer inline-flex items-center gap-1 text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 transition"
                            >
                                <Plus class="w-3 h-3" />
                                Kategori Baru
                            </button>
                        </div>

                        <Select v-if="!showNewCategory" v-model="form.category_id">
                            <SelectTrigger
                                id="category_id"
                                class="w-full py-3 px-4 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white data-[placeholder]:text-gray-400 border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500"
                            >
                                <div class="flex items-center gap-2">
                                    <FolderTree class="h-5 w-5 text-gray-400 shrink-0" />
                                    <SelectValue placeholder="Pilih kategori (opsional)" />
                                </div>
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem :value="null">— Tanpa Kategori —</SelectItem>
                                <SelectItem v-for="c in localCategories" :key="c.id" :value="c.id">
                                    {{ c.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>

                        <div v-else class="flex gap-2">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                    <FolderTree class="h-5 w-5 text-gray-400" />
                                </div>
                                <Input
                                    v-model="newCategoryName"
                                    type="text"
                                    placeholder="Nama kategori baru..."
                                    autofocus
                                    class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white border-blue-500"
                                    @keyup.enter="submitNewCategory"
                                    @keyup.esc="cancelNewCategory"
                                />
                            </div>
                            <button
                                type="button"
                                @click="submitNewCategory"
                                :disabled="savingCategory || !newCategoryName.trim()"
                                class="w-11 h-11 shrink-0 inline-flex items-center justify-center rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white transition disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <Loader2 v-if="savingCategory" class="w-5 h-5 animate-spin" />
                                <Check v-else class="w-5 h-5" />
                            </button>
                            <button
                                type="button"
                                @click="cancelNewCategory"
                                class="w-11 h-11 shrink-0 inline-flex items-center justify-center rounded-xl border-2 border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                            >
                                <X class="w-5 h-5" />
                            </button>
                        </div>

                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Opsional. Bisa dikosongkan atau tambah baru langsung.
                        </p>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.category_id" />
                    </div>
                </div>

                <!-- Status -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        Status <span class="text-red-500">*</span>
                    </Label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label
                            v-for="opt in statusOptions"
                            :key="opt.value"
                            class="flex flex-col items-start gap-1 p-3 border-2 rounded-xl cursor-pointer transition hover:scale-[1.02]"
                            :class="[
                                form.status === opt.value
                                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300'
                            ]"
                        >
                            <input type="radio" :value="opt.value" v-model="form.status" class="sr-only" />
                            <div class="flex items-center gap-2 w-full">
                                <component
                                    :is="opt.value === 'published' ? Eye : EyeOff"
                                    class="w-4 h-4"
                                    :class="form.status === opt.value ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500'"
                                />
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ opt.label }}
                                </span>
                            </div>
                            <span class="text-xs text-gray-500 dark:text-gray-400 pl-6">
                                {{ opt.desc }}
                            </span>
                        </label>
                    </div>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.status" />
                </div>

                <!-- Tags -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2">
                            <TagIcon class="h-5 w-5" />
                            Tags
                            <span class="text-xs font-normal text-gray-400">({{ form.tags.length }} dipilih)</span>
                        </Label>
                        <button
                            v-if="!showNewTag"
                            type="button"
                            @click="showNewTag = true"
                            class="cursor-pointer inline-flex items-center gap-1 text-xs font-medium text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 transition"
                        >
                            <Plus class="w-3 h-3" />
                            Tag Baru
                        </button>
                    </div>

                    <div
                        v-if="localTags.length"
                        class="flex flex-wrap gap-2 p-3 border-2 border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-900/50 max-h-40 overflow-y-auto"
                    >
                        <button
                            v-for="tag in localTags"
                            :key="tag.id"
                            type="button"
                            @click="toggleTag(tag.id)"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-full transition border-2"
                            :class="[
                                isTagSelected(tag.id)
                                    ? 'bg-emerald-500 border-emerald-500 text-white'
                                    : 'bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:border-emerald-400'
                            ]"
                        >
                            <TagIcon class="w-3 h-3" />
                            {{ tag.name }}
                            <X v-if="isTagSelected(tag.id)" class="w-3 h-3" />
                        </button>
                    </div>
                    <div v-else class="p-4 border-2 border-dashed border-gray-200 dark:border-gray-600 rounded-xl text-center text-sm text-gray-400">
                        Belum ada tag.
                    </div>

                    <div v-if="showNewTag" class="mt-3 flex gap-2">
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <TagIcon class="h-4 w-4 text-gray-400" />
                            </div>
                            <Input
                                v-model="newTagName"
                                type="text"
                                placeholder="Nama tag baru..."
                                autofocus
                                class="pl-10 h-11 border-2 rounded-xl transition focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white border-emerald-500 text-sm"
                                @keyup.enter="submitNewTag"
                                @keyup.esc="cancelNewTag"
                            />
                        </div>
                        <button
                            type="button"
                            @click="submitNewTag"
                            :disabled="savingTag || !newTagName.trim()"
                            class="w-11 h-11 shrink-0 inline-flex items-center justify-center rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white transition disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <Loader2 v-if="savingTag" class="w-5 h-5 animate-spin" />
                            <Check v-else class="w-5 h-5" />
                        </button>
                        <button
                            type="button"
                            @click="cancelNewTag"
                            class="w-11 h-11 shrink-0 inline-flex items-center justify-center rounded-xl border-2 border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                        >
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <InputError class="mt-1.5 text-sm" :message="form.errors.tags" />
                </div>

                <!-- Thumbnail -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <ImageIcon class="h-5 w-5" />
                        Thumbnail
                        <span class="text-xs font-normal text-gray-400">(rasio 16:9, otomatis di-crop)</span>
                    </Label>

                    <div class="flex flex-col sm:flex-row gap-4 items-start">
                        <div class="w-full sm:w-48 h-32 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 overflow-hidden relative bg-gray-50 dark:bg-gray-900/50 flex items-center justify-center group">
                            <template v-if="croppedPreview">
                                <img :src="croppedPreview" class="w-full h-full object-cover" alt="Thumbnail preview" />
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                    <button type="button" @click="editCrop" class="p-2 rounded-full bg-blue-500 text-white hover:bg-blue-600 transition shadow-lg" title="Crop ulang">
                                        <Crop class="w-4 h-4" />
                                    </button>
                                    <button type="button" @click="removeThumbnail" class="p-2 rounded-full bg-red-500 text-white hover:bg-red-600 transition shadow-lg" title="Hapus">
                                        <X class="w-4 h-4" />
                                    </button>
                                </div>
                            </template>
                            <template v-else>
                                <div class="text-center text-gray-400 p-4">
                                    <ImageIcon class="w-8 h-8 mx-auto mb-2 opacity-50" />
                                    <p class="text-xs">Belum ada gambar</p>
                                </div>
                            </template>
                        </div>

                        <div class="flex-1">
                            <label class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 hover:border-blue-500 dark:hover:border-blue-500 rounded-xl transition text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Upload class="w-4 h-4" />
                                {{ croppedPreview ? 'Ganti Gambar' : 'Pilih Gambar' }}
                                <input type="file" accept="image/*" class="hidden" @change="handleThumbnail" />
                            </label>

                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Biarkan kosong untuk pakai gambar lama. Maks 2MB, format JPG/PNG/WEBP.
                            </p>

                            <InputError class="mt-1.5 text-sm" :message="form.errors.thumbnail" />
                        </div>
                    </div>
                </div>

                <!-- Figcaption -->
                <div>
                    <Label for="figcaption" class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2">
                        <Type class="h-4 w-4" />
                        Caption Gambar
                        <span class="text-xs font-normal text-gray-400">(opsional)</span>
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <Type class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                        </div>
                        <Input
                            id="figcaption"
                            v-model="form.figcaption"
                            type="text"
                            placeholder="Contoh: Foto: Dok. Bondowoso Kab / Deskripsi singkat gambar"
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[
                                form.errors.figcaption
                                    ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        />
                    </div>
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        Caption akan tampil di bawah gambar.
                    </p>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.figcaption" />
                </div>

                <!-- Content -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-2">
                        <FileText class="h-5 w-5" />
                        Content <span class="text-red-500">*</span>
                    </Label>
                    <CKEditor v-model="form.content" placeholder="Tulis isi artikel di sini..." />
                    <InputError class="mt-1.5 text-sm" :message="form.errors.content" />
                </div>

                <!-- Featured + Published At -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6 items-start">
                    <div>
                        <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                            <Star class="h-5 w-5" />
                            Featured
                        </Label>
                        <label
                            class="flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition hover:border-yellow-400"
                            :class="[
                                form.is_featured
                                    ? 'border-yellow-500 bg-yellow-50 dark:bg-yellow-900/20'
                                    : 'border-gray-200 dark:border-gray-600'
                            ]"
                        >
                            <input type="checkbox" v-model="form.is_featured" class="mt-0.5 w-4 h-4 rounded border-gray-300 text-yellow-500 focus:ring-yellow-500" />
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">
                                    Tandai sebagai artikel unggulan
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    Artikel featured tampil lebih menonjol.
                                </p>
                            </div>
                            <Star class="w-5 h-5 shrink-0" :class="form.is_featured ? 'text-yellow-500 fill-yellow-500' : 'text-gray-300'" />
                        </label>
                    </div>

                    <div>
                        <Label for="published_at" class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2">
                            <Calendar class="h-4 w-4" />
                            Publish Date
                        </Label>
                        <div class="mt-1.5">
                            <Input
                                id="published_at"
                                v-model="form.published_at"
                                type="datetime-local"
                                class="w-full py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500"
                            />
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Kosongkan untuk otomatis saat publish.
                        </p>
                    </div>
                </div>

                <!-- Preview -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <Check class="h-5 w-5" />
                        Preview
                    </Label>
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-start gap-3">
                            <div class="w-20 h-20 rounded-lg overflow-hidden bg-gray-200 dark:bg-gray-700 shrink-0 flex items-center justify-center">
                                <img v-if="croppedPreview" :src="croppedPreview" class="w-full h-full object-cover" />
                                <ImageIcon v-else class="w-6 h-6 text-gray-400" />
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start gap-2">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white line-clamp-2">
                                        {{ form.title || 'Judul artikel' }}
                                    </p>
                                    <Star v-if="form.is_featured" class="w-4 h-4 text-yellow-500 fill-yellow-500 shrink-0 mt-0.5" />
                                </div>
                                <p class="text-xs text-gray-400 dark:text-gray-500 font-mono mt-0.5 truncate">
                                    /artikel/{{ form.title !== props.article.title ? 'otomatis-dari-judul-baru' : props.article.slug }}
                                </p>
                                <p v-if="form.figcaption" class="text-xs text-gray-500 dark:text-gray-400 italic mt-0.5 line-clamp-1">
                                    {{ form.figcaption }}
                                </p>

                                <div class="flex flex-wrap items-center gap-2 mt-2">
                                    <span v-if="categoryName" class="inline-block px-2 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300">
                                        {{ categoryName }}
                                    </span>
                                    <span
                                        v-for="tag in selectedTags.slice(0, 3)"
                                        :key="tag.id"
                                        class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300"
                                    >
                                        <TagIcon class="w-2.5 h-2.5" />
                                        {{ tag.name }}
                                    </span>
                                    <span v-if="selectedTags.length > 3" class="text-xs text-gray-400">
                                        +{{ selectedTags.length - 3 }} tag
                                    </span>
                                </div>
                            </div>

                            <span
                                :class="[
                                    'text-xs px-2 py-1 rounded-full font-medium shrink-0',
                                    form.status === 'published'
                                        ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300'
                                        : 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300'
                                ]"
                            >
                                {{ form.status }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/articles"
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
                        {{ form.processing ? 'Updating...' : 'Update Article' }}
                    </Button>
                </div>
            </form>
        </div>

        <!-- Crop Modal -->
        <Teleport to="body">
            <div
                v-if="showCropperModal"
                class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4"
                @mousedown.self="onBackdropMouseDown"
                @mouseup.self="onBackdropMouseUp"
            >
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-2">
                            <Crop class="w-5 h-5 text-blue-600" />
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Crop Thumbnail (16:9)
                            </h3>
                        </div>
                        <button @click="cancelCrop" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="flex-1 overflow-hidden bg-gray-900 p-4">
                        <div class="h-[50vh] flex items-center justify-center">
                            <img ref="cropImageEl" :src="originalImage || ''" alt="Crop" class="max-w-full max-h-full" />
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 p-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex gap-2 w-full sm:w-auto">
                            <button type="button" @click="rotateCrop" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition">
                                <RotateCw class="w-4 h-4" />
                                Rotate
                            </button>
                            <button type="button" @click="resetCrop" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition">
                                Reset
                            </button>
                        </div>

                        <div class="flex gap-2 w-full sm:w-auto">
                            <button type="button" @click="cancelCrop" class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition">
                                Batal
                            </button>
                            <Button type="button" @click="applyCrop" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-6 bg-linear-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-blue-500/25 text-sm">
                                <Check class="w-4 h-4" />
                                Terapkan Crop
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<style scoped>
* {
    transition: all 0.2s ease;
}

input:focus,
textarea:focus,
[data-slot="select-trigger"]:focus {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.dark input,
.dark select,
.dark textarea {
    color-scheme: dark;
}

:deep(.cropper-view-box) {
    outline: 2px solid #3b82f6;
    outline-color: #3b82f6;
}

:deep(.cropper-line) {
    background-color: #3b82f6;
}

:deep(.cropper-point) {
    background-color: #3b82f6;
}
</style>