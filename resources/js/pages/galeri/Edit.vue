<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { computed, nextTick, ref, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import Heading from '@/components/Heading.vue';
import {
    ArrowLeft, Save, Type, Image as ImageIcon, Film,
    Upload, X, Star, Eye, EyeOff, Hash, Link as LinkIcon,
    CheckCircle, PlayCircle, Crop, RotateCw,
} from '@lucide/vue';
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Galeri', href: '/admin/galeri' },
            { title: 'Edit Media', href: '/admin/galeri/edit' },
        ],
    },
});

const props = defineProps<{
    item: {
        id: number;
        judul: string;
        tipe: 'image' | 'video';
        file: string | null;
        file_url: string | null;
        youtube_id: string | null;
        url_embed: string | null;
        is_featured: boolean;
        urutan: number;
        is_active: boolean;
    };
}>();

const { success, error, confirmAction } = useSweetAlert();

// ============ Form ============
const form = useForm({
    judul: props.item.judul,
    tipe: props.item.tipe,
    file: null as File | null,
    remove_file: false,
    youtube_id: props.item.youtube_id ?? '',
    url_embed: props.item.url_embed ?? '',
    is_featured: props.item.is_featured,
    urutan: props.item.urutan,
    is_active: props.item.is_active,
    _method: 'put',
});

// ============ Image preview ============
const originalImage = ref<string | null>(null);
const imagePreview = ref<string | null>(props.item.file_url);
const showCropperModal = ref(false);
const cropImageEl = ref<HTMLImageElement | null>(null);
let cropperInstance: Cropper | null = null;
const backdropMouseDownTarget = ref<EventTarget | null>(null);

// Reset saat item berubah
watch(
    () => props.item,
    (val) => {
        form.judul = val.judul;
        form.tipe = val.tipe;
        form.file = null;
        form.remove_file = false;
        form.youtube_id = val.youtube_id ?? '';
        form.url_embed = val.url_embed ?? '';
        form.is_featured = val.is_featured;
        form.urutan = val.urutan;
        form.is_active = val.is_active;
        imagePreview.value = val.file_url;
        originalImage.value = null;
        form.clearErrors();
    },
    { deep: true },
);

// ============ Tipe switch ============
const tipe = computed({
    get: () => form.tipe,
    set: (v: 'image' | 'video') => {
        form.tipe = v;
        if (v === 'image') {
            form.youtube_id = '';
            form.url_embed = '';
        } else {
            // pindah ke video: kalau ada file lama, minta hapus
            if (imagePreview.value && !form.file) {
                form.remove_file = true;
            }
            form.file = null;
            imagePreview.value = null;
            originalImage.value = null;
        }
        form.clearErrors('file', 'youtube_id');
    },
});

// ============ Cropper ============
const onBackdropMouseDown = (e: MouseEvent) => { backdropMouseDownTarget.value = e.target; };
const onBackdropMouseUp = (e: MouseEvent) => {
    if (e.target === e.currentTarget && backdropMouseDownTarget.value === e.currentTarget) cancelCrop();
    backdropMouseDownTarget.value = null;
};

const handleImage = (e: Event) => {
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
            aspectRatio: NaN,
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
        width: 1600,
        imageSmoothingQuality: 'high',
    });
    canvas.toBlob(
        (blob) => {
            if (!blob) return;
            const file = new File([blob], 'galeri.jpg', {
                type: 'image/jpeg',
                lastModified: Date.now(),
            });
            form.file = file;
            form.remove_file = false; // ada gambar baru, tidak perlu hapus
            imagePreview.value = URL.createObjectURL(blob);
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

const rotateCrop = () => cropperInstance?.rotate(90);
const resetCrop = () => cropperInstance?.reset();
const cancelCrop = () => {
    closeCropper();
    originalImage.value = null;
};

const editCrop = () => {
    if (!imagePreview.value) return;
    originalImage.value = imagePreview.value;
    nextTick(() => openCropper());
};

const removeImage = () => {
    form.file = null;
    form.remove_file = true; // minta backend hapus file lama
    imagePreview.value = null;
    originalImage.value = null;
};

// ============ YouTube ============
const youtubePreviewThumb = computed(() => {
    const id = form.youtube_id.trim();
    return id ? `https://img.youtube.com/vi/${id}/hqdefault.jpg` : null;
});

const extractYoutubeId = (val: string): string => {
    const m = val.match(
        /(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=|shorts\/))([\w-]{11})/,
    );
    return m ? m[1] : val.trim();
};

// ============ Validasi ============
const isFormValid = computed(() => {
    if (!form.judul.trim()) return false;
    if (form.tipe === 'image') {
        // di edit: valid kalau ada preview (existing) yang tidak dihapus, ATAU ada file baru
        return form.file !== null || (imagePreview.value !== null && !form.remove_file);
    }
    if (form.tipe === 'video') return form.youtube_id.trim().length >= 6;
    return false;
});

// ============ Submit ============
const submit = () => {
    form.post(`/admin/galeri/${props.item.id}`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => success('Media galeri berhasil diperbarui!'),
        onError: (errors) => {
            const first = Object.values(errors)[0];
            if (first) error(first as string);
        },
    });
};

const handleSubmit = () => {
    confirmAction('Simpan', `Perbarui media "${form.judul}"?`, () => submit());
};
</script>

<template>
    <Head title="Edit Media Galeri" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Media Galeri</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Perbarui informasi media galeri desa
                </p>
            </div>
            <Link
                href="/admin/galeri"
                class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition w-full sm:w-auto"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Kembali
            </Link>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading variant="small" title="Detail Media" description="Perbarui data media di bawah" class="mb-6" />

            <form @submit.prevent="handleSubmit" class="space-y-6">

                <!-- ============ Tipe Media ============ -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 block">
                        Tipe Media <span class="text-red-500">*</span>
                    </Label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label
                            class="flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition"
                            :class="tipe === 'image'
                                ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm'
                                : 'border-gray-200 dark:border-gray-600 hover:border-gray-300'"
                        >
                            <input type="radio" value="image" v-model="tipe" class="sr-only" />
                            <ImageIcon class="w-5 h-5 shrink-0 mt-0.5"
                                       :class="tipe === 'image' ? 'text-blue-600' : 'text-gray-400'" />
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">Foto / Gambar</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    Upload file gambar (jpg, png, webp)
                                </p>
                            </div>
                            <CheckCircle v-if="tipe === 'image'" class="w-5 h-5 text-blue-600 shrink-0" />
                        </label>

                        <label
                            class="flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition"
                            :class="tipe === 'video'
                                ? 'border-rose-500 bg-rose-50 dark:bg-rose-900/20 shadow-sm'
                                : 'border-gray-200 dark:border-gray-600 hover:border-gray-300'"
                        >
                            <input type="radio" value="video" v-model="tipe" class="sr-only" />
                            <Film class="w-5 h-5 shrink-0 mt-0.5"
                                  :class="tipe === 'video' ? 'text-rose-600' : 'text-gray-400'" />
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">Video YouTube</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    Embed video dari YouTube
                                </p>
                            </div>
                            <CheckCircle v-if="tipe === 'video'" class="w-5 h-5 text-rose-600 shrink-0" />
                        </label>
                    </div>
                </div>

                <!-- ============ Judul ============ -->
                <div>
                    <Label for="judul" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Judul <span class="text-red-500">*</span>
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <Type class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                        </div>
                        <Input
                            id="judul"
                            v-model="form.judul"
                            type="text"
                            placeholder="Kantor & Gerbang Desa Jeruk SokSok"
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[form.errors.judul ? 'border-red-500' : 'border-gray-200 dark:border-gray-600']"
                        />
                    </div>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.judul" />
                </div>

                <!-- ============ Upload Foto ============ -->
                <div v-if="tipe === 'image'">
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <ImageIcon class="h-5 w-5" />
                        File Gambar
                        <span class="text-xs font-normal text-gray-400">(kosongkan jika tidak ganti)</span>
                    </Label>

                    <div class="flex flex-col sm:flex-row gap-4 items-start">
                        <div class="w-40 h-40 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 overflow-hidden relative bg-gray-50 dark:bg-gray-900/50 flex items-center justify-center group shrink-0">
                            <template v-if="imagePreview">
                                <img :src="imagePreview" class="w-full h-full object-cover" alt="Preview" />
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                    <button type="button" @click="editCrop"
                                            class="p-2 rounded-full bg-blue-500 text-white hover:bg-blue-600 transition shadow-lg"
                                            title="Crop ulang">
                                        <Crop class="w-4 h-4" />
                                    </button>
                                    <button type="button" @click="removeImage"
                                            class="p-2 rounded-full bg-red-500 text-white hover:bg-red-600 transition shadow-lg"
                                            title="Hapus">
                                        <X class="w-4 h-4" />
                                    </button>
                                </div>
                            </template>
                            <template v-else>
                                <div class="text-center text-gray-400 p-3">
                                    <ImageIcon class="w-10 h-10 mx-auto mb-2 opacity-50" />
                                    <p class="text-xs">Belum ada gambar</p>
                                </div>
                            </template>
                        </div>

                        <div class="flex-1">
                            <label class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 hover:border-blue-500 rounded-xl transition text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Upload class="w-4 h-4" />
                                {{ imagePreview ? 'Ganti Gambar' : 'Pilih Gambar' }}
                                <input type="file" accept="image/*" class="hidden" @change="handleImage" />
                            </label>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Format: JPG, PNG, WEBP. Maks 3MB. Bisa di-crop setelah upload.
                            </p>
                            <InputError class="mt-1.5 text-sm" :message="form.errors.file" />
                        </div>
                    </div>
                </div>

                <!-- ============ Video YouTube ============ -->
                <div v-else>
                    <Label for="youtube_id" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        YouTube URL atau ID <span class="text-red-500">*</span>
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <LinkIcon class="h-5 w-5 text-gray-400 group-focus-within:text-rose-500 transition" />
                        </div>
                        <Input
                            id="youtube_id"
                            :model-value="form.youtube_id"
                            @update:model-value="(v) => (form.youtube_id = extractYoutubeId(String(v)))"
                            type="text"
                            placeholder="Tempel URL YouTube atau ID (mis. hRGoq-W_wRo)"
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-rose-500/20 focus:border-rose-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[form.errors.youtube_id ? 'border-red-500' : 'border-gray-200 dark:border-gray-600']"
                        />
                    </div>
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        URL otomatis diekstrak jadi ID. Contoh: <code>https://youtu.be/hRGoq-W_wRo</code>
                    </p>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.youtube_id" />

                    <!-- Preview thumbnail YouTube -->
                    <div v-if="youtubePreviewThumb" class="mt-3 flex items-start gap-3">
                        <div class="w-40 aspect-video rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-700 shrink-0 relative group">
                            <img :src="youtubePreviewThumb" alt="YouTube preview"
                                 class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-slate-950/30 flex items-center justify-center">
                                <PlayCircle class="w-8 h-8 text-white opacity-90" />
                            </div>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            <p class="font-medium text-gray-700 dark:text-gray-300">ID: {{ form.youtube_id }}</p>
                            <p class="mt-1">Thumbnail diambil otomatis dari YouTube.</p>
                        </div>
                    </div>
                </div>

                <!-- ============ Media Utama + Urutan ============ -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6 items-start">
                    <div>
                        <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                            <Star class="h-5 w-5" />
                            Media Utama
                        </Label>
                        <label
                            class="flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition"
                            :class="form.is_featured
                                ? 'border-yellow-500 bg-yellow-50 dark:bg-yellow-900/20'
                                : 'border-gray-200 dark:border-gray-600'"
                        >
                            <input type="checkbox" v-model="form.is_featured"
                                   class="mt-0.5 w-4 h-4 rounded border-gray-300 text-yellow-500 focus:ring-yellow-500" />
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">
                                    Tandai sebagai media utama
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    Media utama tampil besar di grid homepage. Hanya 1 yang aktif.
                                </p>
                            </div>
                            <Star class="w-5 h-5 shrink-0"
                                  :class="form.is_featured ? 'text-yellow-500 fill-yellow-500' : 'text-gray-300'" />
                        </label>
                    </div>

                    <div>
                        <Label for="urutan" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Urutan <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <Hash class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="urutan"
                                v-model.number="form.urutan"
                                type="number"
                                min="0"
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                :class="[form.errors.urutan ? 'border-red-500' : 'border-gray-200 dark:border-gray-600']"
                            />
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Angka kecil tampil lebih dulu.
                        </p>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.urutan" />
                    </div>
                </div>

                <!-- ============ Status ============ -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 block">
                        Status
                    </Label>
                    <label
                        class="flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition"
                        :class="form.is_active
                            ? 'border-green-500 bg-green-50 dark:bg-green-900/20'
                            : 'border-gray-200 dark:border-gray-600'"
                    >
                        <input type="checkbox" v-model="form.is_active"
                               class="mt-0.5 w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500" />
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Aktif / Tampilkan</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                Jika dinonaktifkan, media tidak muncul di galeri publik.
                            </p>
                        </div>
                        <component :is="form.is_active ? Eye : EyeOff" class="w-5 h-5 shrink-0"
                                   :class="form.is_active ? 'text-green-600' : 'text-gray-400'" />
                    </label>
                </div>

                <!-- ============ Actions ============ -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/galeri"
                        class="w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition font-medium text-sm"
                    >
                        Cancel
                    </Link>
                    <Button
                        type="submit"
                        :disabled="form.processing || !isFormValid"
                        class="cursor-pointer w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-blue-500/25 disabled:opacity-50 disabled:cursor-not-allowed text-sm"
                    >
                        <Save class="w-4 h-4" />
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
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
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-2">
                            <Crop class="w-5 h-5 text-blue-600" />
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Crop Gambar</h3>
                        </div>
                        <button @click="cancelCrop"
                                class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="flex-1 overflow-hidden bg-gray-900 p-4">
                        <div class="h-[55vh] flex items-center justify-center">
                            <img ref="cropImageEl" :src="originalImage || ''" alt="Crop" class="max-w-full max-h-full" />
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 p-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex gap-2 w-full sm:w-auto">
                            <button type="button" @click="rotateCrop"
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition">
                                <RotateCw class="w-4 h-4" /> Rotate
                            </button>
                            <button type="button" @click="resetCrop"
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition">
                                Reset
                            </button>
                        </div>

                        <div class="flex gap-2 w-full sm:w-auto">
                            <button type="button" @click="cancelCrop"
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition">
                                Batal
                            </button>
                            <Button type="button" @click="applyCrop"
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-6 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-blue-500/25 text-sm">
                                <CheckCircle class="w-4 h-4" /> Terapkan Crop
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<style scoped>
:deep(.cropper-view-box) {
    outline: 2px solid #3b82f6;
    outline-color: #3b82f6;
}
:deep(.cropper-line) { background-color: #3b82f6; }
:deep(.cropper-point) { background-color: #3b82f6; }
</style>