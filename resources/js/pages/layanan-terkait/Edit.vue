<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { computed, ref, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import Heading from '@/components/Heading.vue';
import IconPicker from '@/components/IconPicker.vue';
import {
    ArrowLeft, Save, Type, AlignLeft, Link as LinkIcon,
    Hash, Eye, EyeOff, Upload, Image as ImageIcon, X,
    ImagePlus, Shapes,
} from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Layanan Terkait', href: '/admin/layanan-terkait' },
            { title: 'Edit Layanan', href: '/admin/layanan-terkait/edit' },
        ],
    },
});

const props = defineProps<{
    item: {
        id: number;
        judul: string;
        deskripsi: string | null;
        ikon: string | null;
        gambar: string | null;
        gambar_url: string | null;
        url: string | null;
        urutan: number;
        is_active: boolean;
    };
}>();

const { success, error, confirmAction } = useSweetAlert();

const form = useForm({
    judul: props.item.judul,
    deskripsi: props.item.deskripsi ?? '',
    ikon: props.item.ikon ?? '',
    gambar: null as File | null,
    remove_gambar: false,          // ⬅️ flag hapus gambar lama
    url: props.item.url ?? '',
    urutan: props.item.urutan,
    is_active: props.item.is_active,
    _method: 'put',
});

// Mode awal: kalau ada gambar_url → 'image', else 'icon'
const mode = ref<'icon' | 'image'>(props.item.gambar_url ? 'image' : 'icon');
const imagePreview = ref<string | null>(props.item.gambar_url);

// Kalau props.item berubah (mis. navigasi ke item lain), reset form
watch(
    () => props.item,
    (val) => {
        form.judul = val.judul;
        form.deskripsi = val.deskripsi ?? '';
        form.ikon = val.ikon ?? '';
        form.gambar = null;
        form.remove_gambar = false;
        form.url = val.url ?? '';
        form.urutan = val.urutan;
        form.is_active = val.is_active;
        mode.value = val.gambar_url ? 'image' : 'icon';
        imagePreview.value = val.gambar_url;
        form.clearErrors();
    },
    { deep: true },
);

// ============ Upload Gambar ============
const handleImage = (e: Event) => {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;

    form.gambar = file;
    form.remove_gambar = false; // batal hapus, karena ada gambar baru
    form.ikon = '';             // kosongkan ikon, gambar yang dipakai

    const reader = new FileReader();
    reader.onload = (ev) => {
        imagePreview.value = ev.target?.result as string;
    };
    reader.readAsDataURL(file);

    (e.target as HTMLInputElement).value = '';
};

const removeImage = () => {
    form.gambar = null;
    form.remove_gambar = true;   // ⬅️ beri tahu backend untuk hapus gambar lama
    imagePreview.value = null;
};

// ============ Pilih Ikon ============
// Saat user pilih ikon (mode icon), gambar lama dianggap dihapus
const onIconChange = (val: string) => {
    form.ikon = val;
    if (val) {
        // Kalau user pilih ikon, hapus gambar lama
        if (imagePreview.value) {
            form.remove_gambar = true;
            imagePreview.value = null;
            form.gambar = null;
        }
    }
};

// ============ Validasi ============
const isFormValid = computed(() => {
    const hasIcon = form.ikon.trim().length > 0;
    const hasImage = form.gambar !== null || (imagePreview.value !== null && !form.remove_gambar);
    return form.judul.trim().length > 0 && (hasIcon || hasImage);
});

// ============ Submit ============
const submit = () => {
    form.post(`/admin/layanan-terkait/${props.item.id}`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => success('Layanan berhasil diperbarui!'),
        onError: (errors) => {
            const first = Object.values(errors)[0];
            if (first) error(first as string);
        },
    });
};

const handleSubmit = () => {
    confirmAction('Simpan', `Perbarui layanan "${form.judul}"?`, () => submit());
};
</script>

<template>
    <Head title="Edit Layanan Terkait" />

    <div class="p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Layanan</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Perbarui kartu layanan di section Ekosistem Digital
                </p>
            </div>
            <Link
                href="/admin/layanan-terkait"
                class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Kembali
            </Link>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading variant="small" title="Detail Layanan" description="Perbarui data layanan di bawah" class="mb-6" />

            <form @submit.prevent="handleSubmit" class="space-y-6">

                <!-- Judul -->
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
                            placeholder="Profil & Layanan Desa"
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[form.errors.judul ? 'border-red-500' : 'border-gray-200 dark:border-gray-600']"
                        />
                    </div>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.judul" />
                </div>

                <!-- Deskripsi -->
                <div>
                    <Label for="deskripsi" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Deskripsi
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <AlignLeft class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                        </div>
                        <Input
                            id="deskripsi"
                            v-model="form.deskripsi"
                            type="text"
                            placeholder="Struktur pemerintahan, visi misi, dan standar pelayanan."
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[form.errors.deskripsi ? 'border-red-500' : 'border-gray-200 dark:border-gray-600']"
                        />
                    </div>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.deskripsi" />
                </div>

                <!-- ============ IKON / GAMBAR ============ -->
                <div>
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 block">
                        Ikon / Gambar Layanan <span class="text-red-500">*</span>
                    </Label>

                    <!-- Tab switcher -->
                    <div class="inline-flex p-1 bg-gray-100 dark:bg-gray-700 rounded-xl mb-3">
                        <button
                            type="button"
                            @click="mode = 'icon'"
                            class="inline-flex items-center gap-2 px-4 py-1.5 text-sm font-medium rounded-lg transition"
                            :class="[
                                mode === 'icon'
                                    ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-sm'
                                    : 'text-gray-600 dark:text-gray-300 hover:text-gray-900'
                            ]"
                        >
                            <Shapes class="w-4 h-4" />
                            Pilih Ikon
                        </button>
                        <button
                            type="button"
                            @click="mode = 'image'"
                            class="inline-flex items-center gap-2 px-4 py-1.5 text-sm font-medium rounded-lg transition"
                            :class="[
                                mode === 'image'
                                    ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-sm'
                                    : 'text-gray-600 dark:text-gray-300 hover:text-gray-900'
                            ]"
                        >
                            <ImagePlus class="w-4 h-4" />
                            Upload Gambar
                        </button>
                    </div>

                    <!-- Mode: Pilih Ikon -->
                    <div v-if="mode === 'icon'">
                        <IconPicker :model-value="form.ikon" @update:model-value="onIconChange" />
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                            Klik salah satu ikon. Ikon tampil di kartu layanan.
                        </p>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.ikon" />
                    </div>

                    <!-- Mode: Upload Gambar -->
                    <div v-else>
                        <div class="flex flex-col sm:flex-row gap-4 items-start">
                            <div class="w-24 h-24 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 overflow-hidden relative bg-gray-50 dark:bg-gray-900/50 flex items-center justify-center group">
                                <template v-if="imagePreview">
                                    <img :src="imagePreview" class="w-full h-full object-cover" alt="Preview" />
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                        <button
                                            type="button"
                                            @click="removeImage"
                                            class="p-2 rounded-full bg-red-500 text-white hover:bg-red-600 transition shadow-lg"
                                            title="Hapus"
                                        >
                                            <X class="w-4 h-4" />
                                        </button>
                                    </div>
                                </template>
                                <template v-else>
                                    <div class="text-center text-gray-400 p-2">
                                        <ImageIcon class="w-7 h-7 mx-auto mb-1 opacity-50" />
                                        <p class="text-[10px]">Belum ada</p>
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
                                    Format: JPG, PNG, WEBP, SVG. Maks 2MB. Disarankan persegi (1:1).
                                </p>
                                <InputError class="mt-1.5 text-sm" :message="form.errors.gambar" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- URL -->
                <div>
                    <Label for="url" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        URL Tujuan
                    </Label>
                    <div class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <LinkIcon class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                        </div>
                        <Input
                            id="url"
                            v-model="form.url"
                            type="text"
                            placeholder="https://... atau /profil"
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[form.errors.url ? 'border-red-500' : 'border-gray-200 dark:border-gray-600']"
                        />
                    </div>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.url" />
                </div>

                <!-- Urutan + Status -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6 items-start">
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

                    <div>
                        <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 block">
                            Status
                        </Label>
                        <label
                            class="flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition"
                            :class="form.is_active ? 'border-green-500 bg-green-50 dark:bg-green-900/20' : 'border-gray-200 dark:border-gray-600'"
                        >
                            <input type="checkbox" v-model="form.is_active" class="mt-0.5 w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500" />
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Aktif / Tampilkan</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    Jika dinonaktifkan, kartu tidak muncul di halaman publik.
                                </p>
                            </div>
                            <component :is="form.is_active ? Eye : EyeOff" class="w-5 h-5 shrink-0" :class="form.is_active ? 'text-green-600' : 'text-gray-400'" />
                        </label>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/layanan-terkait"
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
    </div>
</template>