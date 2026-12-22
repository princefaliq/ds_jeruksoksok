<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { usePermission } from '@/composables/usePermission';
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
import { Shield, Save, ArrowLeft, CheckCircle, Tag, Lock } from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Permissions',
                href: '/admin/permissions',
            },
            {
                title: 'Edit Permission',
                href: '#',
            },
        ],
    },
});

// Props dari controller
const props = defineProps<{
    permission: {
        id: number;
        name: string;
        guard_name: string;
    };
}>();

const { can } = usePermission();
const { success, error, confirmAction } = useSweetAlert();

// Form state — diisi dari data permission
const form = useForm({
    name: props.permission.name,
    guard_name: props.permission.guard_name,
});

// Pilihan guard
const guards = [
    { value: 'web', label: 'web' },
    { value: 'api', label: 'api' },
];

// Preview nama permission
const namePreview = computed(() => {
    return form.name || 'resource.action';
});

// Validasi form
const isFormValid = computed(() => {
    return (
        form.name.length > 0 &&
        /^[a-z0-9_-]+(\.[a-z0-9_-]+)*$/i.test(form.name) &&   // ✅ tambah "-"
        form.guard_name.length > 0
    );
});

// Submit form
const submit = () => {
    form.put(`/admin/permissions/${props.permission.id}`, {
        onSuccess: () => {
            success('Permission updated successfully!');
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

// Konfirmasi sebelum submit
const handleSubmit = () => {
    confirmAction('Simpan', 'Are you sure you want to update this permission?', () => {
        submit();
    });
};

// Reset form ke data awal
const resetForm = () => {
    form.name = props.permission.name;
    form.guard_name = props.permission.guard_name;
    form.clearErrors();
};
</script>

<template>
    <Head title="Edit Permission" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Edit Permission
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Update permission information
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
                description="Update the permission details below"
                class="mb-6"
            />

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Grid 2 Kolom -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6 items-start">
                    <!-- Kolom Kiri: Name -->
                    <div>
                        <Label for="name" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Permission Name <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <Tag class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="name"
                                v-model="form.name"
                                type="text"
                                placeholder="user.view"
                                required
                                autofocus
                                class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white font-mono"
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
                            Gunakan format
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">resource.action</code>,
                            contoh:
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">user.create</code>,
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">role.delete</code>
                        </p>

                        <InputError class="mt-1.5 text-sm flex items-center gap-1" :message="form.errors.name">
                            <template v-slot:default="{ message }">
                                <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                {{ message }}
                            </template>
                        </InputError>
                    </div>

                    <!-- Kolom Kanan: Guard -->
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
                                <SelectItem
                                    v-for="guard in guards"
                                    :key="guard.value"
                                    :value="guard.value"
                                >
                                    {{ guard.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>

                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Biasanya
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">web</code>
                            untuk aplikasi web,
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">api</code>
                            untuk API.
                        </p>

                        <InputError class="mt-1.5 text-sm flex items-center gap-1" :message="form.errors.guard_name">
                            <template v-slot:default="{ message }">
                                <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                {{ message }}
                            </template>
                        </InputError>
                    </div>
                </div>

                <!-- Preview -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <Shield class="h-5 w-5" />
                        Preview
                    </Label>
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-purple-500 flex items-center justify-center text-white font-medium">
                                {{ (form.name || '?').charAt(0).toUpperCase() }}
                            </div>
                            <div>
                                <p class="text-sm font-mono font-medium text-gray-900 dark:text-white">
                                    {{ namePreview }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    Guard: <span class="font-mono">{{ form.guard_name }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/permissions"
                        class="w-full sm:w-auto h-9 px-6 inline-flex items-center justify-center text-center text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition font-medium text-sm"
                    >
                        Cancel
                    </Link>
                    <button
                        type="reset"
                        @click="resetForm"
                        class="cursor-pointer w-full sm:w-auto h-9 px-6 inline-flex items-center justify-center text-center text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-xl transition font-medium text-sm"
                    >
                        Reset
                    </button>
                    <Button
                        type="submit"
                        :disabled="form.processing || !isFormValid"
                        class="w-full sm:w-auto h-9 px-6 inline-flex items-center justify-center gap-2 cursor-pointer bg-linear-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none text-sm"
                    >
                        <Save class="w-4 h-4" />
                        {{ form.processing ? 'Updating...' : 'Update Permission' }}
                    </Button>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>
/* Smooth transitions */
* {
    transition: all 0.2s ease;
}

/* Custom input focus */
input:focus,
[data-slot="select-trigger"]:focus {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

/* Dark mode input */
.dark input,
.dark select {
    color-scheme: dark;
}
</style>