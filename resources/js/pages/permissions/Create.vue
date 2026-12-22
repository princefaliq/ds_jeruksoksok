<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { usePermission } from '@/composables/usePermission';
import { computed, ref, watch } from 'vue';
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
    Shield, Save, ArrowLeft, CheckCircle, Tag, Lock,
    Layers, Pencil, Eye, Plus, Trash2, X, Check,
} from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Permissions', href: '/admin/permissions' },
            { title: 'Create New Permission', href: '/admin/permissions/create' },
        ],
    },
});

const { can } = usePermission();
const { success, error, confirmAction } = useSweetAlert();

// ============================================
// Mode: 'bulk' | 'manual'
// ============================================
const mode = ref<'bulk' | 'manual'>('bulk');

// ============================================
// Form state
// ============================================
const form = useForm({
    guard_name: 'web',
    permissions: [] as string[],
});

// State untuk mode bulk
const bulkResource = ref('');
const bulkActions = ref<string[]>(['view', 'create', 'edit', 'delete']);

// State untuk mode manual
const manualInput = ref('');

// Pilihan guard
const guards = [
    { value: 'web', label: 'web' },
    { value: 'api', label: 'api' },
];

// Daftar action yang tersedia
const AVAILABLE_ACTIONS = [
    { value: 'view',   label: 'View',   icon: Eye,     description: 'Melihat data' },
    { value: 'create', label: 'Create', icon: Plus,    description: 'Menambah data' },
    { value: 'edit',   label: 'Edit',   icon: Pencil,  description: 'Mengubah data' },
    { value: 'delete', label: 'Delete', icon: Trash2,  description: 'Menghapus data' },
];

// ============================================
// Sync form.permissions berdasarkan mode
// ============================================

// Watch untuk BULK mode: generate dari resource + actions
watch(
    [bulkResource, bulkActions],
    () => {
        if (mode.value !== 'bulk') return;

        const resource = bulkResource.value.trim().toLowerCase();
        if (!resource) {
            form.permissions = [];
            return;
        }
        form.permissions = bulkActions.value.map((action) => `${resource}.${action}`);
    },
    { deep: true, immediate: true }
);

// Watch untuk MANUAL mode: hanya 1 permission
watch(
    manualInput,
    (val) => {
        if (mode.value !== 'manual') return;
        form.permissions = val.trim() ? [val.trim().toLowerCase()] : [];
    },
    { immediate: true }
);

// Saat mode berubah, reset yang tidak relevan
watch(mode, (newMode) => {
    form.clearErrors();
    if (newMode === 'bulk') {
        manualInput.value = '';
        const resource = bulkResource.value.trim().toLowerCase();
        form.permissions = resource
            ? bulkActions.value.map((a) => `${resource}.${a}`)
            : [];
    } else {
        bulkResource.value = '';
        bulkActions.value = ['view', 'create', 'edit', 'delete'];
        form.permissions = manualInput.value.trim() ? [manualInput.value.trim().toLowerCase()] : [];
    }
});

// ============================================
// Handler untuk BULK mode
// ============================================

const toggleBulkAction = (action: string) => {
    if (bulkActions.value.includes(action)) {
        bulkActions.value = bulkActions.value.filter((a) => a !== action);
    } else {
        bulkActions.value = [...bulkActions.value, action];
    }
};

const toggleAllBulkActions = () => {
    if (bulkActions.value.length === AVAILABLE_ACTIONS.length) {
        bulkActions.value = [];
    } else {
        bulkActions.value = AVAILABLE_ACTIONS.map((a) => a.value);
    }
};

// ============================================
// Validasi
// ============================================

const isBulkValid = computed(() => {
    const resource = bulkResource.value.trim();
    return (
        resource.length > 0 &&
        /^[a-z0-9_-]+$/i.test(resource) &&   // ✅ tambah "-"
        bulkActions.value.length > 0
    );
});

const isManualValid = computed(() => {
    const input = manualInput.value.trim();
    return input.length > 0 && /^[a-z0-9_-]+(\.[a-z0-9_-]+)*$/i.test(input);
    //                              ✅ tambah "-"  ✅ tambah "-"
});

const isFormValid = computed(() => {
    if (form.guard_name.length === 0) return false;
    return mode.value === 'bulk' ? isBulkValid.value : isManualValid.value;
});

// ============================================
// Submit
// ============================================

const submit = () => {
    form.post('/admin/permissions', {
        onSuccess: () => {
            const count = form.permissions.length;
            success(
                count === 1
                    ? 'Permission created successfully!'
                    : `${count} permissions created successfully!`
            );
            router.visit('/admin/permissions');
        },
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) {
                error(firstError as string);
            }
        },
    });
};

const handleSubmit = () => {
    const count = form.permissions.length;
    const message = mode.value === 'bulk'
        ? `Buat ${count} permission untuk resource "${bulkResource.value}"?`
        : `Buat permission "${manualInput.value}"?`;

    confirmAction('Simpan', message, () => submit());
};

// Reset
const resetForm = () => {
    form.reset();
    form.guard_name = 'web';
    form.permissions = [];
    bulkResource.value = '';
    bulkActions.value = ['view', 'create', 'edit', 'delete'];
    manualInput.value = '';
    form.clearErrors();
};
</script>

<template>
    <Head title="Create New Permission" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Create New Permission
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Generate otomatis dari resource atau buat manual
                </p>
            </div>

            <Link
                href="/admin/permissions"
                class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Back to Permissions
            </Link>
        </div>

        <!-- Form Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading
                variant="small"
                title="Permission Information"
                description="Pilih mode di bawah untuk membuat permission"
                class="mb-6"
            />

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Tab Mode -->
                <div class="flex gap-2 p-1 bg-gray-100 dark:bg-gray-900/50 rounded-xl">
                    <button
                        type="button"
                        @click="mode = 'bulk'"
                        class="flex-1 py-2.5 px-4 rounded-lg text-sm font-medium transition-all flex items-center justify-center gap-2 cursor-pointer"
                        :class="mode === 'bulk'
                            ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-sm'
                            : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200'"
                    >
                        <Layers class="w-4 h-4" />
                        Bulk Generator
                        <span class="text-xs text-gray-400">(recommended)</span>
                    </button>
                    <button
                        type="button"
                        @click="mode = 'manual'"
                        class="flex-1 py-2.5 px-4 rounded-lg text-sm font-medium transition-all flex items-center justify-center gap-2 cursor-pointer"
                        :class="mode === 'manual'
                            ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-sm'
                            : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200'"
                    >
                        <Pencil class="w-4 h-4" />
                        Manual
                    </button>
                </div>

                <!-- Guard (common untuk kedua mode) -->
                <div>
                    <Label for="guard_name" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Guard Name <span class="text-red-500">*</span>
                    </Label>
                    <Select v-model="form.guard_name">
                        <SelectTrigger
                            id="guard_name"
                            class="w-full mt-1.5 py-3 px-4 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white data-[placeholder]:text-gray-400"
                            :class="[
                                form.errors.guard_name
                                    ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                    : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                            ]"
                        >
                            <div class="flex items-center gap-2">
                                <Lock class="h-5 w-5 text-gray-400 shrink-0" />
                                <SelectValue placeholder="Pilih guard" />
                            </div>
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="guard in guards" :key="guard.value" :value="guard.value">
                                {{ guard.label }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <InputError class="mt-1.5 text-sm flex items-center gap-1" :message="form.errors.guard_name">
                        <template v-slot:default="{ message }">
                            <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            {{ message }}
                        </template>
                    </InputError>
                </div>

                <!-- ============================================
                     MODE: BULK
                     ============================================ -->
                <template v-if="mode === 'bulk'">
                    <!-- Resource Name -->
                    <div>
                        <Label for="resource" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Resource Name <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <Tag class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="resource"
                                v-model="bulkResource"
                                type="text"
                                placeholder="user"
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white font-mono"
                                :class="[
                                    bulkResource && !isBulkValid
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                            <div v-if="bulkResource && isBulkValid" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <CheckCircle class="h-5 w-5 text-green-500" />
                            </div>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Cukup 1 kata. Contoh:
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">user</code>,
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">role</code>,
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">product</code>
                        </p>
                    </div>

                    <!-- Actions -->
                    <div>
                        <div class="flex items-center justify-between mb-3 flex-wrap gap-3">
                            <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2">
                                <Shield class="h-5 w-5" />
                                Actions <span class="text-red-500">*</span>
                                <span class="text-xs font-normal text-gray-500 dark:text-gray-400 ml-2">
                                    {{ bulkActions.length }} selected
                                </span>
                            </Label>
                            <button
                                type="button"
                                @click="toggleAllBulkActions"
                                class="text-xs px-3 py-1.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300 hover:bg-blue-100 dark:hover:bg-blue-900/50 rounded-lg transition font-medium cursor-pointer"
                            >
                                {{ bulkActions.length === AVAILABLE_ACTIONS.length ? 'Deselect All' : 'Select All' }}
                            </button>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <label
                                v-for="action in AVAILABLE_ACTIONS"
                                :key="action.value"
                                class="flex flex-col items-start gap-1 p-3 border-2 rounded-xl cursor-pointer transition hover:scale-[1.02]"
                                :class="[
                                    bulkActions.includes(action.value)
                                        ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300'
                                ]"
                            >
                                <div class="flex items-center gap-2 w-full">
                                    <input
                                        type="checkbox"
                                        :value="action.value"
                                        :checked="bulkActions.includes(action.value)"
                                        @change="toggleBulkAction(action.value)"
                                        class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500 cursor-pointer"
                                    />
                                    <component :is="action.icon" class="w-4 h-4 text-gray-500" />
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                        {{ action.label }}
                                    </span>
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-400 pl-6">
                                    {{ action.description }}
                                </span>
                            </label>
                        </div>
                    </div>
                </template>

                <!-- ============================================
                     MODE: MANUAL
                     ============================================ -->
                <template v-else>
                    <div>
                        <Label for="manual_permission" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Permission Name <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <Tag class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="manual_permission"
                                v-model="manualInput"
                                type="text"
                                placeholder="report.generate"
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white font-mono"
                                :class="[
                                    manualInput && !isManualValid
                                        ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500'
                                        : 'border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            />
                            <div v-if="manualInput && isManualValid" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <CheckCircle class="h-5 w-5 text-green-500" />
                            </div>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Format:
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">resource.action</code>.
                            Contoh:
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">report.generate</code>,
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">user.approve</code>
                        </p>
                    </div>
                </template>

                <!-- Preview -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <Check class="h-5 w-5" />
                        Permission yang akan dibuat
                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400">
                            ({{ form.permissions.length }})
                        </span>
                    </Label>

                    <div
                        v-if="form.permissions.length"
                        class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700"
                    >
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div
                                v-for="perm in form.permissions"
                                :key="perm"
                                class="flex items-center gap-2 px-3 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg"
                            >
                                <div class="w-6 h-6 rounded-full bg-purple-500 flex items-center justify-center text-white text-xs font-medium shrink-0">
                                    {{ perm.charAt(0).toUpperCase() }}
                                </div>
                                <span class="text-xs font-mono text-gray-700 dark:text-gray-300 truncate">
                                    {{ perm }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div
                        v-else
                        class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-6 border border-dashed border-gray-300 dark:border-gray-600 text-center"
                    >
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ mode === 'bulk'
                                ? 'Ketik resource name di atas untuk melihat preview permission'
                                : 'Ketik permission name di atas untuk melihat preview' }}
                        </p>
                    </div>

                    <InputError class="mt-2 text-sm flex items-center gap-1" :message="form.errors.permissions">
                        <template v-slot:default="{ message }">
                            <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            {{ message }}
                        </template>
                    </InputError>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/permissions"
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
                        <template v-if="form.processing">Creating...</template>
                        <template v-else-if="form.permissions.length === 1">Create Permission</template>
                        <template v-else>Create {{ form.permissions.length }} Permissions</template>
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