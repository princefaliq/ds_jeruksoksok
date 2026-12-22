<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { usePermission } from '@/composables/usePermission';
import { computed, ref } from 'vue';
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
import { Shield, Save, ArrowLeft, CheckCircle, Tag, Lock, ChevronDown } from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Roles',
                href: '/admin/roles',
            },
            {
                title: 'Edit Role',
                href: '#',
            },
        ],
    },
});

// Props dari controller
const props = defineProps<{
    role: {
        id: number;
        name: string;
        guard_name: string;
        permissions: number[]; // array of permission IDs
    };
    permissionGroups: Array<{
        group: string;
        permissions: Array<{
            id: number;
            name: string;
        }>;
    }>;
}>();

const { can } = usePermission();
const { success, error, confirmAction } = useSweetAlert();

// Form state — diisi dari data role
const form = useForm({
    name: props.role.name,
    guard_name: props.role.guard_name,
    permissions: [...props.role.permissions] as number[],
});

// Pilihan guard
const guards = [
    { value: 'web', label: 'web' },
    { value: 'api', label: 'api' },
];

// Preview nama role
const namePreview = computed(() => {
    return form.name || 'role-name';
});

// Total permission terpilih
const selectedCount = computed(() => form.permissions.length);

// Total permission keseluruhan
const totalPermissions = computed(() => {
    return props.permissionGroups.reduce((sum, g) => sum + g.permissions.length, 0);
});

// State untuk grup yang di-collapse
const collapsedGroups = ref<Record<string, boolean>>({});

const toggleGroup = (groupName: string) => {
    collapsedGroups.value[groupName] = !collapsedGroups.value[groupName];
};

const isGroupCollapsed = (groupName: string) => {
    return collapsedGroups.value[groupName] === true;
};

// Cek apakah semua permission di grup tertentu terpilih
const isGroupAllChecked = (group: { permissions: Array<{ id: number }> }) => {
    if (group.permissions.length === 0) return false;
    return group.permissions.every((p) => form.permissions.includes(p.id));
};

// Cek apakah sebagian permission di grup terpilih
const isGroupIndeterminate = (group: { permissions: Array<{ id: number }> }) => {
    const checked = group.permissions.filter((p) => form.permissions.includes(p.id));
    return checked.length > 0 && checked.length < group.permissions.length;
};

// Toggle semua permission di grup
const toggleGroupAll = (group: { permissions: Array<{ id: number }> }) => {
    const ids = group.permissions.map((p) => p.id);
    const allChecked = isGroupAllChecked(group);

    if (allChecked) {
        form.permissions = form.permissions.filter((id) => !ids.includes(id));
    } else {
        const newIds = ids.filter((id) => !form.permissions.includes(id));
        form.permissions = [...form.permissions, ...newIds];
    }
};

// Select all / clear all
const selectAllPermissions = () => {
    form.permissions = props.permissionGroups.flatMap((g) =>
        g.permissions.map((p) => p.id)
    );
};

const clearAllPermissions = () => {
    form.permissions = [];
};

// Validasi form
const isFormValid = computed(() => {
    return (
        form.name.length > 0 &&
        /^[a-z0-9\s\-_]+$/i.test(form.name) &&
        form.guard_name.length > 0 &&
        form.permissions.length > 0
    );
});

// Submit form
const submit = () => {
    form.put(`/admin/roles/${props.role.id}`, {
        onSuccess: () => {
            success('Role updated successfully!');
            router.visit('/admin/roles');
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
    confirmAction('Simpan', 'Are you sure you want to update this role?', () => {
        submit();
    });
};

// Reset form ke data awal
const resetForm = () => {
    form.name = props.role.name;
    form.guard_name = props.role.guard_name;
    form.permissions = [...props.role.permissions];
    form.clearErrors();
};
</script>

<template>
    <Head title="Edit Role" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Edit Role
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Update role information and permissions
                </p>
            </div>

            <Link
                href="/admin/roles"
                class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition"
            >
                <ArrowLeft class="w-4 h-4 mr-2" />
                Back to Roles
            </Link>
        </div>

        <!-- Form Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading
                variant="small"
                title="Role Information"
                description="Update the role details below"
                class="mb-6"
            />

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Grid 2 Kolom -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6 items-start">
                    <!-- Kolom Kiri: Name -->
                    <div>
                        <Label for="name" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            Role Name <span class="text-red-500">*</span>
                        </Label>
                        <div class="relative group mt-1.5">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                <Tag class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                            </div>
                            <Input
                                id="name"
                                v-model="form.name"
                                type="text"
                                placeholder="Super Admin"
                                required
                                autofocus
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

                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            Contoh:
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">Super Admin</code>,
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">Editor</code>,
                            <code class="font-mono bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded">Viewer</code>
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

                <!-- Permissions -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
                        <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2">
                            <Shield class="h-5 w-5" />
                            Assign Permissions <span class="text-red-500">*</span>
                            <span class="text-xs font-normal text-gray-500 dark:text-gray-400 ml-2">
                                {{ selectedCount }} / {{ totalPermissions }} selected
                            </span>
                        </Label>

                        <div class="flex gap-2">
                            <button
                                type="button"
                                @click="selectAllPermissions"
                                class="text-xs px-3 py-1.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300 hover:bg-blue-100 dark:hover:bg-blue-900/50 rounded-lg transition font-medium cursor-pointer"
                            >
                                Select All
                            </button>
                            <button
                                type="button"
                                @click="clearAllPermissions"
                                class="text-xs px-3 py-1.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg transition font-medium cursor-pointer"
                            >
                                Clear
                            </button>
                        </div>
                    </div>

                    <!-- Group List -->
                    <div class="space-y-3">
                        <div
                            v-for="group in permissionGroups"
                            :key="group.group"
                            class="border-2 border-gray-200 dark:border-gray-600 rounded-xl overflow-hidden"
                        >
                            <!-- Group Header -->
                            <div
                                class="flex items-center justify-between px-4 py-3 bg-gray-50 dark:bg-gray-900/50 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-900/70 transition"
                                @click="toggleGroup(group.group)"
                            >
                                <div class="flex items-center gap-3">
                                    <input
                                        type="checkbox"
                                        :checked="isGroupAllChecked(group)"
                                        :indeterminate.prop="isGroupIndeterminate(group)"
                                        @click.stop
                                        @change="toggleGroupAll(group)"
                                        class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500 cursor-pointer"
                                    />
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ group.group }}
                                    </span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                        ({{ group.permissions.length }})
                                    </span>
                                </div>
                                <ChevronDown
                                    class="w-4 h-4 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': !isGroupCollapsed(group.group) }"
                                />
                            </div>

                            <!-- Group Content -->
                            <div
                                v-show="!isGroupCollapsed(group.group)"
                                class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 bg-white dark:bg-gray-800"
                            >
                                <label
                                    v-for="permission in group.permissions"
                                    :key="permission.id"
                                    class="flex items-center gap-2 p-2.5 border-2 rounded-lg cursor-pointer transition hover:bg-gray-50 dark:hover:bg-gray-700/50"
                                    :class="[
                                        form.permissions.includes(permission.id)
                                            ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20'
                                            : 'border-gray-200 dark:border-gray-600'
                                    ]"
                                >
                                    <input
                                        type="checkbox"
                                        :value="permission.id"
                                        v-model="form.permissions"
                                        class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500 cursor-pointer shrink-0"
                                    />
                                    <span class="text-xs font-mono text-gray-700 dark:text-gray-300 truncate">
                                        {{ permission.name }}
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-if="!permissionGroups.length"
                        class="mt-4 p-8 text-center border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl"
                    >
                        <Shield class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-2" />
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Belum ada permission. Buat permission terlebih dahulu di menu Permissions.
                        </p>
                    </div>

                    <InputError class="mt-3 text-sm flex items-center gap-1" :message="form.errors.permissions">
                        <template v-slot:default="{ message }">
                            <span v-if="message" class="inline-block w-1.5 h-1.5 rounded-full bg-red-500"></span>
                            {{ message }}
                        </template>
                    </InputError>

                    <p v-if="!form.permissions.length" class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        Please select at least one permission
                    </p>
                </div>

                <!-- Preview -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2 mb-3">
                        <Shield class="h-5 w-5" />
                        Preview
                    </Label>
                    <div class="bg-gray-50 dark:bg-gray-900/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-500 flex items-center justify-center text-white font-medium">
                                {{ (form.name || '?').charAt(0).toUpperCase() }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ namePreview }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    Guard: <span class="font-mono">{{ form.guard_name }}</span>
                                    · {{ selectedCount }} permissions selected
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link
                        href="/admin/roles"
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
                        {{ form.processing ? 'Updating...' : 'Update Role' }}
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