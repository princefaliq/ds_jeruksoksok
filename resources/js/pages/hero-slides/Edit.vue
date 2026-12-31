<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { computed, nextTick, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import Heading from '@/components/Heading.vue';
import {
    ArrowLeft, Save, Image as ImageIcon, X, Type,
    Eye, EyeOff, Upload, Crop, RotateCw, Check,
    Hash,
} from '@lucide/vue';
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Hero Slides', href: '/admin/hero-slides' },
            { title: 'Edit Slide', href: '/admin/hero-slides/edit' },
        ],
    },
});

const props = defineProps<{
    slide: {
        id: number;
        image_path: string;
        image_url: string;
        image_alt: string | null;
        order: number;
        is_active: boolean;
        created_at: string;
    };
}>();

const { success, error, confirmAction } = useSweetAlert();

// ============ Backdrop mousedown/up guard ============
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

// ============ Form ============
const form = useForm({
    image: null as File | null,
    image_alt: props.slide.image_alt ?? '',
    order: props.slide.order ?? 0,
    is_active: props.slide.is_active ?? true,
    _method: 'put', // Laravel method spoofing untuk update via POST (karena file upload)
});

// ============ Existing image ============
const existingImageUrl = ref<string | null>(props.slide.image_url || null);
const removeExistingImage = ref(false);

// ============ Image + Crop ============
const originalImage = ref<string | null>(null);
const croppedPreview = ref<string | null>(null);
const showCropperModal = ref(false);
const cropImageEl = ref<HTMLImageElement | null>(null);
let cropperInstance: Cropper | null = null;

const handleImage = (e: Event) => {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;

    // Validasi MIME
    const allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!allowed.includes(file.type)) {
        error('File harus berformat JPG, PNG, atau WEBP.');
        (e.target as HTMLInputElement).value = '';
        return;
    }

    // Validasi ukuran max 4MB
    if (file.size > 4 * 1024 * 1024) {
        error('Ukuran gambar maksimal 4MB.');
        (e.target as HTMLInputElement).value = '';
        return;
    }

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
        width: 1920,
        height: 1080,
        imageSmoothingQuality: 'high',
    });

    canvas.toBlob(
        (blob) => {
            if (!blob) return;

            const file = new File([blob], 'hero-slide.jpg', {
                type: 'image/jpeg',
                lastModified: Date.now(),
            });

            form.image = file;
            croppedPreview.value = URL.createObjectURL(blob);
            removeExistingImage.value = false; // batal hapus gambar lama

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

const editCrop = () => {
    if (!croppedPreview.value) return;
    originalImage.value = croppedPreview.value;
    nextTick(() => openCropper());
};

// Hapus gambar yang baru dipilih (kembali ke existing)
const removeNewImage = () => {
    form.image = null;
    if (croppedPreview.value) {
        URL.revokeObjectURL(croppedPreview.value);
    }
    croppedPreview.value = null;
    originalImage.value = null;
};

// Hapus gambar existing (akan dikirim `remove_image: true` ke backend)
const removeExisting = () => {
    confirmAction(
        'Hapus Gambar',
        'Gambar slide akan dihapus. Lanjutkan?',
        () => {
            removeExistingImage.value = true;
            existingImageUrl.value = null;
            removeNewImage();
        }
    );
};

// Batalkan hapus existing
const restoreExisting = () => {
    removeExistingImage.value = false;
    existingImageUrl.value = props.slide.image_url || null;
};

// ============ Validasi ============
const isFormValid = computed(() => {
    // Gambar wajib ada: bisa dari file baru, existing, atau... kalau dihapus tanpa ganti = invalid
    const hasImage =
        !!form.image ||
        (!removeExistingImage.value && !!existingImageUrl.value);
    return hasImage;
});

// ============ Submit ============
const submit = () => {
    form
        .transform((data) => ({
            ...data,
            remove_image: removeExistingImage.value ? true : undefined,
        }))
        .post(`/admin/hero-slides/${props.slide.id}`, {
            forceFormData: true,
            onSuccess: () => {
                success('Slide updated successfully!');
                router.visit('/admin/hero-slides');
            },
            onError: (errors) => {
                const firstError = Object.values(errors)[0];
                if (firstError) error(firstError as string);
            },
        });
};

const handleSubmit = () => {
    confirmAction(
        'Simpan Perubahan',
        'Are you sure you want to update this slide?',
        () => submit()
    );
};

const resetForm = () => {
    form.reset();
    form.clearErrors();
    removeNewImage();
    restoreExisting();
};
</script>

<template>
    <Head title="Edit Slide" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Edit Hero Slide
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Perbarui informasi slide
                </p>
            </div>

            <Link
                href="/admin/hero-slides"
                class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition w-full sm:w-auto"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Back to Slides
            </Link>
        </div>

        <!-- Form Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading
                variant="small"
                title="Slide Information"
                description="Perbarui informasi slide di bawah ini"
                class="mb-6"
            />

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- ============ Image ============ -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <ImageIcon class="h-5 w-5" />
                        Image
                        <span class="text-red-500">*</span>
                        <span class="text-xs font-normal text-gray-400">(rasio 16:9, otomatis di-crop)</span>
                    </Label>

                    <div class="flex flex-col sm:flex-row gap-4 items-start">
                        <!-- Preview box -->
                        <div class="w-full sm:w-72 h-40 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 overflow-hidden relative bg-gray-50 dark:bg-gray-900/50 flex items-center justify-center group">
                            <!-- Prioritas: croppedPreview (file baru) > existingImageUrl -->
                            <template v-if="croppedPreview">
                                <img :src="croppedPreview" class="w-full h-full object-cover" alt="Slide preview" />
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                    <button type="button" @click="editCrop" class="p-2 rounded-full bg-blue-500 text-white hover:bg-blue-600 transition shadow-lg" title="Crop ulang">
                                        <Crop class="w-4 h-4" />
                                    </button>
                                    <button type="button" @click="removeNewImage" class="p-2 rounded-full bg-red-500 text-white hover:bg-red-600 transition shadow-lg" title="Batalkan gambar baru">
                                        <X class="w-4 h-4" />
                                    </button>
                                </div>
                            </template>
                            <template v-else-if="existingImageUrl && !removeExistingImage">
                                <img :src="existingImageUrl" class="w-full h-full object-cover" alt="Current slide" />
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                    <button type="button" @click="removeExisting" class="p-2 rounded-full bg-red-500 text-white hover:bg-red-600 transition shadow-lg" title="Hapus gambar">
                                        <X class="w-4 h-4" />
                                    </button>
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2">
                                    <p class="text-[10px] text-white font-medium">Gambar saat ini</p>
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
                            <!-- Tombol pilih/ganti gambar -->
                            <label class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 hover:border-blue-500 dark:hover:border-blue-500 rounded-xl transition text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Upload class="w-4 h-4" />
                                {{ croppedPreview ? 'Ganti Gambar Baru' : existingImageUrl && !removeExistingImage ? 'Ganti Gambar' : 'Pilih Gambar' }}
                                <input type="file" accept="image/*" class="hidden" @change="handleImage" />
                            </label>

                            <!-- Info: gambar existing -->
                            <p v-if="existingImageUrl && !removeExistingImage && !croppedPreview" class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Gambar saat ini akan dipertahankan jika tidak diganti.
                            </p>
                            <p v-else-if="croppedPreview" class="mt-2 text-xs text-emerald-600 dark:text-emerald-400 font-medium">
                                ✓ Gambar baru siap disimpan (akan menggantikan gambar lama).
                            </p>
                            <p v-else-if="removeExistingImage" class="mt-2 text-xs text-red-600 dark:text-red-400 font-medium">
                                Gambar akan dihapus. Pilih gambar baru untuk menggantinya.
                            </p>

                            <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                                Format: JPG, PNG, WEBP. Maks 4MB. Akan di-crop ke rasio 16:9 (1920×1080).
                            </p>

                            <!-- Tombol restore kalau existing dihapus -->
                            <button
                                v-if="removeExistingImage"
                                type="button"
                                @click="restoreExisting"
                                class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 transition"
                            >
                                <RotateCw class="w-3 h-3" />
                                Batalkan hapus gambar
                            </button>

                            <InputError class="mt-1.5 text-sm" :message="form.errors.image" />
                        </div>
                    </div>
                </div>

                <!-- ============ Alt Text ============ -->
                <div>
                    <Label for="image_alt" class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2">
                        <Type class="h-4 w-4" />
                        Alt Text
                        <span class="text-xs font-normal text-gray-400">(opsional)</span>
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <Type class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                        </div>
                        <Input
                            id="image_alt"
                            v-model="form.image_alt"
                            type="text"
                            placeholder="Misal: Infografis APBDes 2026"
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[
                                form.errors.image_alt
                                    ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        />
                    </div>
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        Deskripsi singkat gambar untuk aksesibilitas & SEO.
                    </p>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.image_alt" />
                </div>

                <!-- ============ Order + Status ============ -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6 items-start">
                    <!-- Order -->
                    <div>
                        <Label for="order" class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2">
                            <Hash class="h-4 w-4" />
                            Order
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <Hash class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="order"
                                v-model.number="form.order"
                                type="number"
                                min="0"
                                placeholder="0"
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                :class="[
                                    form.errors.order
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Urutan tampil slide (angka kecil tampil lebih dulu).
                        </p>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.order" />
                    </div>

                    <!-- Status -->
                    <div>
                        <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                            <Eye class="h-4 w-4" />
                            Status
                        </Label>
                        <label
                            class="flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition hover:border-emerald-400"
                            :class="[
                                form.is_active
                                    ? 'border-emerald-500 bg-emerald-50 dark:bg-emerald-900/20'
                                    : 'border-gray-200 dark:border-gray-600'
                            ]"
                        >
                            <input type="checkbox" v-model="form.is_active" class="mt-0.5 w-4 h-4 rounded border-gray-300 text-emerald-500 focus:ring-emerald-500" />
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">
                                    Aktifkan slide ini
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    Hanya slide aktif yang tampil di homepage.
                                </p>
                            </div>
                            <component
                                :is="form.is_active ? Eye : EyeOff"
                                class="w-5 h-5 shrink-0"
                                :class="form.is_active ? 'text-emerald-500' : 'text-gray-300'"
                            />
                        </label>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.is_active" />
                    </div>
                </div>

                <!-- ============ Preview ============ -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <Check class="h-5 w-5" />
                        Preview
                    </Label>
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-start gap-3">
                            <div class="w-32 h-20 rounded-lg overflow-hidden bg-gray-200 dark:bg-gray-700 shrink-0 flex items-center justify-center">
                                <img
                                    v-if="croppedPreview"
                                    :src="croppedPreview"
                                    class="w-full h-full object-cover"
                                />
                                <img
                                    v-else-if="existingImageUrl && !removeExistingImage"
                                    :src="existingImageUrl"
                                    class="w-full h-full object-cover"
                                />
                                <ImageIcon v-else class="w-6 h-6 text-gray-400" />
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white line-clamp-2">
                                    {{ form.image_alt || 'Alt text belum diisi' }}
                                </p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 font-mono mt-0.5 truncate">
                                    Order: #{{ form.order }}
                                </p>
                                <div class="flex items-center gap-2 mt-2">
                                    <span
                                        :class="[
                                            'inline-flex items-center gap-1 text-xs px-2 py-1 rounded-full font-medium',
                                            form.is_active
                                                ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300'
                                                : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400'
                                        ]"
                                    >
                                        <component :is="form.is_active ? Eye : EyeOff" class="w-3 h-3" />
                                        {{ form.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                    <span
                                        v-if="croppedPreview"
                                        class="text-xs px-2 py-1 rounded-full font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300"
                                    >
                                        Gambar baru
                                    </span>
                                    <span
                                        v-else-if="removeExistingImage"
                                        class="text-xs px-2 py-1 rounded-full font-medium bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300"
                                    >
                                        Gambar dihapus
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ Actions ============ -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/hero-slides"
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
                        {{ form.processing ? 'Updating...' : 'Update Slide' }}
                    </Button>
                </div>
            </form>
        </div>

        <!-- ============ Crop Modal ============ -->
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
                                Crop Slide (16:9)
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
textarea:focus {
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