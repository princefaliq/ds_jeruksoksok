<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { computed, nextTick, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import Heading from '@/components/Heading.vue';
import CKEditor from '@/components/CKEditor.vue';
import {
    ArrowLeft, Save, FileText, Check, CheckCircle,
    Image as ImageIcon, X, Upload, Crop, RotateCw,
    Loader2, Type, User, Quote, Heading as HeadingIcon,
} from '@lucide/vue';
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Profil Desa', href: '/admin/profil' },
            { title: 'Edit Profil', href: '/admin/profil' },
        ],
    },
});

const props = defineProps<{
    profil: {
        id: number | null;
        judul_atas: string;
        judul_utama: string;
        judul_highlight: string;
        konten: string;
        kutipan_penutup: string;
        nama_kepala_desa: string;
        jabatan: string;
        foto_kepala_desa: string | null;
        foto_url: string | null;
    };
}>();

const { success, error, confirmAction } = useSweetAlert();

// ============ Form ============
const form = useForm({
    judul_atas: props.profil.judul_atas ?? '',
    judul_utama: props.profil.judul_utama ?? '',
    judul_highlight: props.profil.judul_highlight ?? '',
    konten: props.profil.konten ?? '',
    kutipan_penutup: props.profil.kutipan_penutup ?? '',
    nama_kepala_desa: props.profil.nama_kepala_desa ?? '',
    jabatan: props.profil.jabatan ?? 'Kepala Desa',
    foto_kepala_desa: null as File | null,
    _method: 'put',
});

// ============ Thumbnail + Crop (rasio 4:5, sesuai desain) ============
const originalImage = ref<string | null>(null);
const croppedPreview = ref<string | null>(props.profil.foto_url);
const showCropperModal = ref(false);
const cropImageEl = ref<HTMLImageElement | null>(null);
let cropperInstance: Cropper | null = null;
const backdropMouseDownTarget = ref<EventTarget | null>(null);

const onBackdropMouseDown = (e: MouseEvent) => {
    backdropMouseDownTarget.value = e.target;
};
const onBackdropMouseUp = (e: MouseEvent) => {
    if (e.target === e.currentTarget && backdropMouseDownTarget.value === e.currentTarget) {
        cancelCrop();
    }
    backdropMouseDownTarget.value = null;
};

const handlePhoto = (e: Event) => {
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
            aspectRatio: 4 / 5,   // ⬅️ rasio foto profil desain (4:5)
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
        width: 800,
        height: 1000,   // 4:5
        imageSmoothingQuality: 'high',
    });

    canvas.toBlob(
        (blob) => {
            if (!blob) return;
            const file = new File([blob], 'foto-kades.jpg', {
                type: 'image/jpeg',
                lastModified: Date.now(),
            });
            form.foto_kepala_desa = file;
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

const rotateCrop = () => cropperInstance?.rotate(90);
const resetCrop = () => cropperInstance?.reset();
const cancelCrop = () => {
    closeCropper();
    originalImage.value = null;
};

const editCrop = () => {
    if (!croppedPreview.value) return;
    originalImage.value = croppedPreview.value;
    nextTick(() => openCropper());
};

const removePhoto = () => {
    form.foto_kepala_desa = null;
    croppedPreview.value = null;
    originalImage.value = null;
};

// ============ Validasi ============
const isFormValid = computed(() => {
    return (
        form.judul_atas.trim().length > 0 &&
        form.judul_utama.trim().length > 0 &&
        form.judul_highlight.trim().length > 0 &&
        form.konten.trim().length > 0 &&
        form.nama_kepala_desa.trim().length > 0
    );
});

// ============ Submit ============
const submit = () => {
    form.post('/admin/profil', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            success('Profil desa berhasil diperbarui!');
        },
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) error(firstError as string);
        },
    });
};

const handleSubmit = () => {
    confirmAction('Simpan Perubahan', 'Perbarui profil desa sekarang?', () => submit());
};

const resetForm = () => {
    form.judul_atas = props.profil.judul_atas ?? '';
    form.judul_utama = props.profil.judul_utama ?? '';
    form.judul_highlight = props.profil.judul_highlight ?? '';
    form.konten = props.profil.konten ?? '';
    form.kutipan_penutup = props.profil.kutipan_penutup ?? '';
    form.nama_kepala_desa = props.profil.nama_kepala_desa ?? '';
    form.jabatan = props.profil.jabatan ?? 'Kepala Desa';
    form.foto_kepala_desa = null;
    croppedPreview.value = props.profil.foto_url;
    originalImage.value = null;
    form.clearErrors();
};
</script>

<template>
    <Head title="Edit Profil Desa" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Edit Profil Desa
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Kelola sambutan Kepala Desa yang tampil di halaman utama
                </p>
            </div>

            <Link
                href="/admin/dashboard"
                class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition w-full sm:w-auto"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Kembali
            </Link>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading
                variant="small"
                title="Informasi Profil"
                description="Isi detail sambutan Kepala Desa"
                class="mb-6"
            />

            <form @submit.prevent="handleSubmit" class="space-y-6">

                <!-- ============ Tagline ============ -->
                <div>
                    <Label for="judul_atas" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tagline (label kecil di atas judul) <span class="text-red-500">*</span>
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <Type class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                        </div>
                        <Input
                            id="judul_atas"
                            v-model="form.judul_atas"
                            type="text"
                            placeholder="Sambutan Kepala Desa"
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[
                                form.errors.judul_atas
                                    ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        />
                    </div>
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        Ditampilkan bersama garis hijau di atas judul utama.
                    </p>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.judul_atas" />
                </div>

                <!-- ============ Judul Utama + Highlight ============ -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6 items-start">
                    <div>
                        <Label for="judul_utama" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Judul Utama <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <HeadingIcon class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="judul_utama"
                                v-model="form.judul_utama"
                                type="text"
                                placeholder="Membangun Desa dengan"
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                :class="[
                                    form.errors.judul_utama
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Bagian teks hitam pada judul.
                        </p>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.judul_utama" />
                    </div>

                    <div>
                        <Label for="judul_highlight" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Judul Highlight (hijau) <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <CheckCircle class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-500 transition" />
                            </div>
                            <Input
                                id="judul_highlight"
                                v-model="form.judul_highlight"
                                type="text"
                                placeholder="Transparansi & Pelayanan"
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                :class="[
                                    form.errors.judul_highlight
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Bagian teks hijau pada judul.
                        </p>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.judul_highlight" />
                    </div>
                </div>

                <!-- ============ Konten Sambutan (CKEditor) ============ -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-2">
                        <FileText class="h-5 w-5" />
                        Isi Sambutan <span class="text-red-500">*</span>
                    </Label>
                    <CKEditor v-model="form.konten" placeholder="Tulis isi sambutan di sini..." />
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        Bebas menambah paragraf, list, bold, dll.
                    </p>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.konten" />
                </div>

                <!-- ============ Kutipan Penutup ============ -->
                <div>
                    <Label for="kutipan_penutup" class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2">
                        <Quote class="h-4 w-4" />
                        Kutipan Penutup
                        <span class="text-xs font-normal text-gray-400">(opsional)</span>
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <Quote class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                        </div>
                        <Input
                            id="kutipan_penutup"
                            v-model="form.kutipan_penutup"
                            type="text"
                            placeholder="Mari bersama membangun desa yang maju..."
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[
                                form.errors.kutipan_penutup
                                    ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        />
                    </div>
                    <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                        Ditampilkan dengan aksen garis vertikal gradasi hijau.
                    </p>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.kutipan_penutup" />
                </div>

                <!-- ============ Nama + Jabatan ============ -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6 items-start">
                    <div>
                        <Label for="nama_kepala_desa" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Nama Kepala Desa <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <User class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="nama_kepala_desa"
                                v-model="form.nama_kepala_desa"
                                type="text"
                                placeholder="Fawaid Ali"
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                :class="[
                                    form.errors.nama_kepala_desa
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                        </div>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.nama_kepala_desa" />
                    </div>

                    <div>
                        <Label for="jabatan" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Jabatan <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <User class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="jabatan"
                                v-model="form.jabatan"
                                type="text"
                                placeholder="Kepala Desa"
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                :class="[
                                    form.errors.jabatan
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                        </div>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.jabatan" />
                    </div>
                </div>

                <!-- ============ Foto Kepala Desa ============ -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <ImageIcon class="h-5 w-5" />
                        Foto Kepala Desa
                        <span class="text-xs font-normal text-gray-400">(rasio 4:5, otomatis di-crop)</span>
                    </Label>

                    <div class="flex flex-col sm:flex-row gap-4 items-start">
                        <div class="w-32 h-40 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 overflow-hidden relative bg-gray-50 dark:bg-gray-900/50 flex items-center justify-center group">
                            <template v-if="croppedPreview">
                                <img :src="croppedPreview" class="w-full h-full object-cover" alt="Foto preview" />
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                    <button type="button" @click="editCrop" class="p-2 rounded-full bg-blue-500 text-white hover:bg-blue-600 transition shadow-lg" title="Crop ulang">
                                        <Crop class="w-4 h-4" />
                                    </button>
                                    <button type="button" @click="removePhoto" class="p-2 rounded-full bg-red-500 text-white hover:bg-red-600 transition shadow-lg" title="Hapus">
                                        <X class="w-4 h-4" />
                                    </button>
                                </div>
                            </template>
                            <template v-else>
                                <div class="text-center text-gray-400 p-4">
                                    <ImageIcon class="w-8 h-8 mx-auto mb-2 opacity-50" />
                                    <p class="text-xs">Belum ada foto</p>
                                </div>
                            </template>
                        </div>

                        <div class="flex-1">
                            <label class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 hover:border-blue-500 dark:hover:border-blue-500 rounded-xl transition text-sm font-medium text-gray-700 dark:text-gray-300">
                                <Upload class="w-4 h-4" />
                                {{ croppedPreview ? 'Ganti Foto' : 'Pilih Foto' }}
                                <input type="file" accept="image/*" class="hidden" @change="handlePhoto" />
                            </label>

                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Format: JPG, PNG, WEBP. Maks 2MB. Akan di-crop ke rasio 4:5 (portrait).
                            </p>

                            <InputError class="mt-1.5 text-sm" :message="form.errors.foto_kepala_desa" />
                        </div>
                    </div>
                </div>

                <!-- ============ Preview ============ -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <Check class="h-5 w-5" />
                        Preview Tampilan
                    </Label>
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-start gap-4">
                            <div class="w-24 h-32 rounded-lg overflow-hidden bg-gray-200 dark:bg-gray-700 shrink-0 flex items-center justify-center">
                                <img v-if="croppedPreview" :src="croppedPreview" class="w-full h-full object-cover" />
                                <User v-else class="w-8 h-8 text-gray-400" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-600">
                                    <span class="h-px w-6 bg-emerald-600"></span>
                                    {{ form.judul_atas || 'Sambutan Kepala Desa' }}
                                </div>
                                <h3 class="mt-1.5 text-lg font-extrabold text-gray-900 dark:text-white leading-tight">
                                    {{ form.judul_utama || 'Judul Utama' }}
                                    <span class="text-emerald-600">{{ form.judul_highlight || 'Highlight' }}</span>
                                </h3>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    {{ form.jabatan || 'Kepala Desa' }} — {{ form.nama_kepala_desa || 'Nama' }}
                                </p>
                                <p v-if="form.kutipan_penutup" class="mt-2 text-xs italic text-gray-600 dark:text-gray-300 border-l-2 border-emerald-500 pl-2">
                                    "{{ form.kutipan_penutup }}"
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ Actions ============ -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/dashboard"
                        class="w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center text-center text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition font-medium text-sm"
                    >
                        Cancel
                    </Link>
                    <button
                        type="button"
                        @click="resetForm"
                        class="cursor-pointer w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center text-center text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition font-medium text-sm"
                    >
                        Reset
                    </button>
                    <Button
                        type="submit"
                        :disabled="form.processing || !isFormValid"
                        class="w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center gap-2 cursor-pointer bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/40 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none text-sm"
                    >
                        <Save class="w-4 h-4" />
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </Button>
                </div>
            </form>
        </div>

        <!-- ============ Crop Modal (4:5) ============ -->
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
                            <Crop class="w-5 h-5 text-emerald-600" />
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Crop Foto (4:5)
                            </h3>
                        </div>
                        <button @click="cancelCrop" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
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
                            <Button type="button" @click="applyCrop" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-6 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-emerald-500/25 text-sm">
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
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
}

.dark input,
.dark textarea {
    color-scheme: dark;
}

:deep(.cropper-view-box) {
    outline: 2px solid #10b981;
    outline-color: #10b981;
}

:deep(.cropper-line) {
    background-color: #10b981;
}

:deep(.cropper-point) {
    background-color: #10b981;
}
</style>