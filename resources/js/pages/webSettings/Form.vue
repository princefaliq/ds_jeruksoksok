<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import Heading from '@/components/Heading.vue';
import {
    ArrowLeft, Save, Check, CheckCircle, X, Upload,
    Settings as SettingsIcon, Key, Tag as TagIcon, Type,
    Eye, EyeOff, Link2, Hash, Info,
} from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Settings', href: '/admin/settings' },
            { title: 'Create Setting', href: '/admin/settings/create' },
        ],
    },
});

// ============ Props ============
interface SettingItem {
    id: number;
    group: string;
    key: string;
    value: string | null;
    type: string;
    label: string;
    description: string | null;
    default: string | null;
    is_public: boolean;
    sort_order: number;
}

const props = defineProps<{
    setting: SettingItem | null;
    groups: Record<string, string>;
    types: string[];
    canEditAll: boolean;
}>();

const isEdit = computed(() => !!props.setting);

// ============ Composables ============
const { success, error, confirmAction } = useSweetAlert();

// ============ Form ============
const form = useForm({
    group:       props.setting?.group ?? 'general',
    key:         props.setting?.key ?? '',
    type:        props.setting?.type ?? 'text',
    label:       props.setting?.label ?? '',
    description: props.setting?.description ?? '',
    value:       props.setting?.value ?? '',
    default:     props.setting?.default ?? '',
    is_public:   props.setting?.is_public ?? true,
    sort_order:  props.setting?.sort_order ?? 0,
});

// ============ Image state ============
const imagePreview = ref<string | null>(
    props.setting?.type === 'image' && props.setting.value
        ? `/storage/${props.setting.value}`
        : null,
);
// ============ Video state ============
const videoPreview = ref<string | null>( 
    props.setting?.type === 'video' && props.setting.value
        ? `/storage/${props.setting.value}`
        : null,
);
const videoMeta = ref<{ name: string; size: string } | null>(null);

// ============ Audio state ============
const audioPreview = ref<string | null>(
    props.setting?.type === 'audio' && props.setting.value
        ? `/storage/${props.setting.value}`
        : null,
);

const audioMeta = ref<{ name: string; size: string } | null>(null);

// ============ Computed ============
const isFormValid = computed(() => {
    // Kalau non-admin, cukup value yang valid (kalau required)
    if (!props.canEditAll) return true;

    return (
        form.group.trim().length > 0 &&
        form.key.trim().length > 0 &&
        form.label.trim().length > 0 &&
        form.type.trim().length > 0
    );
});

const valuePlaceholder = computed(() => {
    return {
        text:     'Masukkan teks...',
        textarea: 'Masukkan teks panjang...',
        email:    'contoh@email.com',
        url:      'https://example.com',
        number:   '0',
        time:     '08:00 - 17:00',
        image:    'Pilih gambar...',
        video:    'Pilih video...',           // ← TAMBAH
        audio:    'Pilih audio...', // ← TAMBAH
        boolean:  'Aktif / Nonaktif',
        json:     '{"key": "value"}',
    }[form.type] ?? 'Masukkan nilai...';
});

const htmlInputType = computed(() => {
    return {
        text:    'text',
        email:   'email',
        url:     'url',
        number:  'number',
        time:    'text',
        json:    'text',
        boolean: 'text',
    }[form.type] ?? 'text';
});

const previewKey = computed(() =>
    form.key
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s-]+/g, '_')
        .replace(/_+/g, '_')
        .replace(/^_|_$/g, '') || 'key_otomatis',
);

// ============ Handlers ============
const onImageChange = (e: Event) => {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;
    form.value = file as any;
    imagePreview.value = URL.createObjectURL(file);
};

const removeImage = () => {
    form.value = '';
    imagePreview.value = null;
};
const onVideoChange = (e: Event) => {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;

    // Ubah 10 * 1024 * 1024 menjadi 20 * 1024 * 1024
    if (file.size > 20 * 1024 * 1024) {
        error('Ukuran video maksimal 20MB');
        return;
    }

    form.value = file as any;
    videoPreview.value = URL.createObjectURL(file);
    videoMeta.value = {
        name: file.name,
        size: (file.size / (1024 * 1024)).toFixed(2) + ' MB',
    };
};

const removeVideo = () => {
    form.value = '';
    videoPreview.value = null;
    videoMeta.value = null;
};

const onAudioChange = (e: Event) => {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;

    // Validasi ukuran (misal max 5MB)
    if (file.size > 5 * 1024 * 1024) {
        error('Ukuran audio maksimal 5MB');
        return;
    }

    form.value = file as any;
    audioPreview.value = URL.createObjectURL(file);
    audioMeta.value = {
        name: file.name,
        size: (file.size / (1024 * 1024)).toFixed(2) + ' MB',
    };
};

const removeAudio = () => {
    form.value = '';
    audioPreview.value = null;
    audioMeta.value = null;
};

// ============ Submit ============
const submit = () => {
    if (isEdit.value && props.setting) {
        if (props.canEditAll) {
            confirmAction('Simpan', `Update setting "${form.label}"?`, () => {
                form.put(`/admin/settings/${props.setting!.id}`, {
                    forceFormData: form.type === 'image' || form.type === 'video'|| form.type === 'audio',
                    onSuccess: () => success('Setting berhasil diperbarui!'),
                    onError: (errors) => {
                        const firstError = Object.values(errors)[0];
                        if (firstError) error(firstError as string);
                    },
                });
            });
        } else {
            confirmAction('Simpan', `Update value "${form.label}"?`, () => {
                form.transform((data) => ({
                    value: data.value,
                })).patch(`/admin/settings/${props.setting!.id}/value`, {
                    forceFormData: form.type === 'image',
                    onSuccess: () => success('Value berhasil diperbarui!'),
                    onError: (errors) => {
                        const firstError = Object.values(errors)[0];
                        if (firstError) error(firstError as string);
                    },
                });
            });
        }
    } else {
        confirmAction('Simpan', `Buat setting "${form.label}"?`, () => {
            form.post('/admin/settings', {
                forceFormData: form.type === 'image',
                onSuccess: () => success('Setting berhasil dibuat!'),
                onError: (errors) => {
                    const firstError = Object.values(errors)[0];
                    if (firstError) error(firstError as string);
                },
            });
        });
    }
};

const resetForm = () => {
    form.reset();
    form.clearErrors();
    imagePreview.value = null;
    videoPreview.value = null;
    videoMeta.value = null;
    audioPreview.value = null;
    audioMeta.value = null;
};
</script>

<template>
    <Head :title="isEdit ? 'Edit Setting' : 'Create Setting'" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ isEdit ? 'Edit Setting' : 'Create Setting' }}
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ isEdit
                        ? (canEditAll
                            ? 'Perbarui konfigurasi setting di bawah ini'
                            : 'Hanya nilai (value) yang dapat diubah')
                        : 'Tambahkan konfigurasi setting baru' }}
                </p>
            </div>

            <Link
                href="/admin/settings"
                class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Back to Settings
            </Link>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading
                variant="small"
                :title="canEditAll ? 'Setting Information' : 'Edit Value'"
                :description="canEditAll
                    ? 'Isi informasi setting di bawah ini'
                    : 'Hanya nilai (value) yang bisa diubah'"
                class="mb-6"
            />

            <form @submit.prevent="submit" class="space-y-6">
                <!-- ═══════════════════════════════════════════════
                     ADMIN ONLY: Group + Type
                     ═══════════════════════════════════════════════ -->
                <template v-if="canEditAll">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Group -->
                        <div>
                            <Label for="group" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Group <span class="text-red-500">*</span>
                            </Label>
                            <div class="relative group mt-1.5">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                    <SettingsIcon class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                                </div>
                                <select
                                    id="group"
                                    v-model="form.group"
                                    class="w-full pl-10 pr-3 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white appearance-none"
                                    :class="[
                                        form.errors.group
                                            ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                            : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                    ]"
                                >
                                    <option v-for="(label, key) in groups" :key="key" :value="key">
                                        {{ label }}
                                    </option>
                                </select>
                            </div>
                            <InputError class="mt-1.5 text-sm" :message="form.errors.group" />
                        </div>

                        <!-- Type -->
                        <div>
                            <Label for="type" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Type <span class="text-red-500">*</span>
                            </Label>
                            <div class="relative group mt-1.5">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                    <Type class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                                </div>
                                <select
                                    id="type"
                                    v-model="form.type"
                                    class="w-full pl-10 pr-3 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white appearance-none"
                                    :class="[
                                        form.errors.type
                                            ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                            : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                    ]"
                                >
                                    <option v-for="t in types" :key="t" :value="t">{{ t }}</option>
                                </select>
                            </div>
                            <InputError class="mt-1.5 text-sm" :message="form.errors.type" />
                        </div>
                    </div>

                    <!-- Key -->
                    <div>
                        <Label for="key" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Key <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <Key class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="key"
                                v-model="form.key"
                                type="text"
                                placeholder="facebook_url"
                                class="pl-10 pr-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white font-mono"
                                :class="[
                                    form.errors.key
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                            <div v-if="form.key && !form.errors.key" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <CheckCircle class="h-5 w-5 text-green-500" />
                            </div>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Identifier unik. Huruf kecil, angka, underscore. Contoh:
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">facebook_url</code>,
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">phone</code>.
                        </p>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.key" />
                    </div>

                    <!-- Label -->
                    <div>
                        <Label for="label" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Label <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <TagIcon class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="label"
                                v-model="form.label"
                                type="text"
                                placeholder="Facebook URL"
                                class="pl-10 pr-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                :class="[
                                    form.errors.label
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                            <div v-if="form.label && !form.errors.label" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <CheckCircle class="h-5 w-5 text-green-500" />
                            </div>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Nama yang tampil di form admin.
                        </p>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.label" />
                    </div>

                    <!-- Description -->
                    <div>
                        <Label for="description" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Deskripsi
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <Info class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="description"
                                v-model="form.description"
                                type="text"
                                placeholder="Link halaman Facebook resmi"
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                :class="[
                                    form.errors.description
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Penjelasan singkat untuk admin lain.
                        </p>
                        <InputError class="mt-1.5 text-sm" :message="form.errors.description" />
                    </div>
                </template>

                <!-- ═══════════════════════════════════════════════
                     SEMUA USER: Info readonly (non-admin)
                     ═══════════════════════════════════════════════ -->
                <div
                    v-if="!canEditAll"
                    class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl border-2 border-gray-200 dark:border-gray-700 space-y-3"
                >
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white shrink-0">
                            <SettingsIcon class="w-5 h-5" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                {{ form.label }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 font-mono">
                                {{ form.key }}
                            </p>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 font-medium">
                            {{ groups[form.group] ?? form.group }}
                        </span>
                    </div>
                    <p v-if="form.description" class="text-xs text-gray-500 dark:text-gray-400">
                        {{ form.description }}
                    </p>
                </div>

                <!-- ═══════════════════════════════════════════════
                     SEMUA USER: VALUE (editable)
                     ═══════════════════════════════════════════════ -->
                <div>
                    <Label for="value" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Value
                    </Label>

                    <!-- IMAGE -->
                    <div v-if="form.type === 'image'" class="mt-1.5 space-y-3">
                        <div v-if="imagePreview" class="relative inline-block">
                            <img
                                :src="imagePreview"
                                alt="Preview"
                                class="max-h-48 rounded-xl border-2 border-gray-200 dark:border-gray-600"
                            />
                            <button
                                type="button"
                                @click="removeImage"
                                class="absolute -top-2 -right-2 p-1.5 bg-red-500 hover:bg-red-600 text-white rounded-full shadow-lg transition cursor-pointer"
                                title="Hapus gambar"
                            >
                                <X class="w-4 h-4" />
                            </button>
                        </div>

                        <label
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:border-blue-500 dark:hover:border-blue-400 bg-gray-50 dark:bg-gray-900/30 transition"
                        >
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <Upload class="w-6 h-6 text-gray-400 mb-2" />
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    <span class="font-semibold">Klik untuk upload</span> atau drag & drop
                                </p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                    PNG, JPG, SVG (max 2MB)
                                </p>
                            </div>
                            <input type="file" accept="image/*" class="hidden" @change="onImageChange" />
                        </label>
                    </div>
                    <!-- VIDEO -->
                    <div v-else-if="form.type === 'video'" class="mt-1.5 space-y-3">
                        <!-- Preview video (jika ada) -->
                        <div v-if="videoPreview" class="relative inline-block">
                            <video
                                :src="videoPreview"
                                controls
                                class="max-h-64 rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-black"
                            ></video>
                            <button
                                type="button"
                                @click="removeVideo"
                                class="absolute -top-2 -right-2 p-1.5 bg-red-500 hover:bg-red-600 text-white rounded-full shadow-lg transition cursor-pointer"
                                title="Hapus video"
                            >
                                <X class="w-4 h-4" />
                            </button>
                            <p v-if="videoMeta" class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                {{ videoMeta.name }} — {{ videoMeta.size }}
                            </p>
                        </div>

                        <!-- Upload area -->
                        <label
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:border-blue-500 dark:hover:border-blue-400 bg-gray-50 dark:bg-gray-900/30 transition"
                        >
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <Upload class="w-6 h-6 text-gray-400 mb-2" />
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    <span class="font-semibold">Klik untuk upload</span> atau drag & drop
                                </p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                    MP4, WebM (max 20MB)
                                </p>
                            </div>
                            <input
                                type="file"
                                accept="video/mp4,video/webm"
                                class="hidden"
                                @change="onVideoChange"
                            />
                        </label>
                    </div>
                    <!-- AUDIO -->
                    <div v-else-if="form.type === 'audio'" class="mt-1.5 space-y-3">
                        <!-- Preview audio (jika ada) -->
                        <div v-if="audioPreview" class="relative inline-block w-full">
                            <audio
                                :src="audioPreview"
                                controls
                                class="w-full rounded-xl border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-900"
                            ></audio>
                            <button
                                type="button"
                                @click="removeAudio"
                                class="absolute -top-2 -right-2 p-1.5 bg-red-500 hover:bg-red-600 text-white rounded-full shadow-lg transition cursor-pointer"
                                title="Hapus audio"
                            >
                                <X class="w-4 h-4" />
                            </button>
                            <p v-if="audioMeta" class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                {{ audioMeta.name }} — {{ audioMeta.size }}
                            </p>
                        </div>

                        <!-- Upload area -->
                        <label
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:border-blue-500 dark:hover:border-blue-400 bg-gray-50 dark:bg-gray-900/30 transition"
                        >
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <Upload class="w-6 h-6 text-gray-400 mb-2" />
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    <span class="font-semibold">Klik untuk upload</span> atau drag & drop
                                </p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                    MP3, WAV, OGG (max 5MB)
                                </p>
                            </div>
                            <input
                                type="file"
                                accept="audio/*"
                                class="hidden"
                                @change="onAudioChange"
                            />
                        </label>
                    </div>
                    <!-- TEXTAREA -->
                    <textarea
                        v-else-if="form.type === 'textarea'"
                        v-model="form.value as any"
                        rows="4"
                        :placeholder="valuePlaceholder"
                        class="mt-1.5 w-full py-3 px-3 text-sm border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white resize-y"
                        :class="[
                            form.errors.value
                                ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                        ]"
                    ></textarea>

                    <!-- JSON -->
                    <textarea
                        v-else-if="form.type === 'json'"
                        v-model="form.value as any"
                        rows="5"
                        :placeholder="valuePlaceholder"
                        class="mt-1.5 w-full py-3 px-3 text-sm font-mono border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white resize-y"
                        :class="[
                            form.errors.value
                                ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                        ]"
                    ></textarea>

                    <!-- BOOLEAN -->
                    <div
                        v-else-if="form.type === 'boolean'"
                        class="mt-1.5 flex items-center gap-3 p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl border-2 border-gray-200 dark:border-gray-600"
                    >
                        <input
                            type="checkbox"
                            :checked="form.value === '1' || form.value === 'true'"
                            @change="form.value = ($event.target as HTMLInputElement).checked ? '1' : '0'"
                            class="w-5 h-5 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 cursor-pointer"
                        />
                        <span class="text-sm text-gray-700 dark:text-gray-300">
                            Aktifkan setting ini
                        </span>
                    </div>

                    <!-- DEFAULT (text, email, url, number, time) -->
                    <div v-else class="relative group mt-1.5">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <component
                                :is="form.type === 'url' ? Link2 : form.type === 'number' ? Hash : form.type === 'email' ? TagIcon : SettingsIcon"
                                class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition"
                            />
                        </div>
                        <Input
                            id="value"
                            v-model="form.value as any"
                            :type="htmlInputType"
                            :placeholder="valuePlaceholder"
                            class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                            :class="[
                                form.errors.value
                                    ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        />
                    </div>

                    <InputError class="mt-1.5 text-sm" :message="form.errors.value" />
                </div>

                <!-- ═══════════════════════════════════════════════
                     ADMIN ONLY: Default, Sort, is_public, Preview
                     ═══════════════════════════════════════════════ -->
                <template v-if="canEditAll">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Default -->
                        <div>
                            <Label for="default" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Default Value
                            </Label>
                            <div class="relative group mt-1.5">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                    <SettingsIcon class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                                </div>
                                <Input
                                    id="default"
                                    v-model="form.default"
                                    type="text"
                                    placeholder="Nilai default"
                                    class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                    :class="[
                                        form.errors.default
                                            ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                            : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                    ]"
                                />
                            </div>
                            <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                                Nilai default jika Value kosong.
                            </p>
                            <InputError class="mt-1.5 text-sm" :message="form.errors.default" />
                        </div>

                        <!-- Sort Order -->
                        <div>
                            <Label for="sort_order" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Urutan Tampil
                            </Label>
                            <div class="relative group mt-1.5">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                    <Hash class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                                </div>
                                <Input
                                    id="sort_order"
                                    v-model.number="form.sort_order"
                                    type="number"
                                    min="0"
                                    placeholder="0"
                                    class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                    :class="[
                                        form.errors.sort_order
                                            ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                            : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                    ]"
                                />
                            </div>
                            <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                                Semakin kecil, semakin atas posisinya.
                            </p>
                            <InputError class="mt-1.5 text-sm" :message="form.errors.sort_order" />
                        </div>
                    </div>

                    <!-- is_public -->
                    <div class="flex items-start gap-3 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border-2 border-blue-100 dark:border-blue-900/30">
                        <input
                            id="is_public"
                            v-model="form.is_public"
                            type="checkbox"
                            class="mt-0.5 w-5 h-5 rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500 cursor-pointer"
                        />
                        <label for="is_public" class="cursor-pointer flex-1">
                            <span class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                <component :is="form.is_public ? Eye : EyeOff" class="w-4 h-4" />
                                Public Setting
                            </span>
                            <span class="block text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Jika dicentang, setting ini bisa diakses oleh publik (frontend).
                            </span>
                        </label>
                    </div>

                    <!-- Preview -->
                    <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                        <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                            <Check class="h-5 w-5" />
                            Preview
                        </Label>
                        <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white shrink-0">
                                    <SettingsIcon class="w-5 h-5" />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                        {{ form.label || 'Label setting' }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 font-mono truncate flex items-center gap-1">
                                        <Key class="w-3 h-3" />
                                        {{ previewKey }}
                                    </p>
                                </div>
                                <div class="flex flex-col items-end gap-1 shrink-0">
                                    <span class="text-xs px-2 py-1 rounded-full bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 font-medium">
                                        {{ groups[form.group] ?? form.group }}
                                    </span>
                                    <span
                                        class="text-xs px-2 py-1 rounded-full font-medium"
                                        :class="form.is_public
                                            ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300'
                                            : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400'"
                                    >
                                        {{ form.is_public ? 'Public' : 'Private' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- ═══════════════════════════════════════════════
                     ACTIONS
                     ═══════════════════════════════════════════════ -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/settings"
                        class="w-full sm:w-auto h-10 px-6 inline-flex items-center justify-center text-center text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition font-medium text-sm"
                    >
                        Cancel
                    </Link>
                    <button
                        v-if="canEditAll"
                        type="button"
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
                        {{ form.processing
                            ? 'Menyimpan...'
                            : (canEditAll
                                ? (isEdit ? 'Update Setting' : 'Create Setting')
                                : 'Update Value') }}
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
select:focus,
textarea:focus,
[data-slot="select-trigger"]:focus {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.dark input,
.dark select,
.dark textarea {
    color-scheme: dark;
}
</style>