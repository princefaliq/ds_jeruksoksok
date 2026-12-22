<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { usePermission } from '@/composables/usePermission';
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import Heading from '@/components/Heading.vue';
import { 
    User, Mail, Shield, Save, ArrowLeft, CheckCircle, Eye, EyeOff, 
    Building2, ShieldCheck, UserCog, Check, Loader2, Search
} from '@lucide/vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Users', href: '/admin/users' },
            { title: 'Edit User', href: '#' },
        ],
    },
});

// Props dari controller
const props = defineProps<{
    user: {
        id: number;
        name: string;
        email: string;
        roles: string[];
        user_type: 'ppid_pusat' | 'ppid_pelaksana';
        opd_code: string | null;
        opd_name: string | null; // Tambahkan opd_name untuk inisialisasi
    };
    roles: Array<{ id: number; name: string; }>;
    user_type: string;
}>();

const { success, error, confirmAction } = useSweetAlert();

// ============ Form ============
const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: '',
    password_confirmation: '',
    roles: [...props.user.roles] as string[],
    user_type: props.user.user_type,
    opd_code: props.user.opd_code || '',
});

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

// ============ OPD Autocomplete State ============
const opdList = ref<Array<{ code: string; name: string; }>>([]);
// Inisialisasi input dengan nama OPD yang tersimpan
const selectedOpdName = ref<string>(props.user.opd_name || '');
const searchOpdQuery = ref(props.user.opd_name || ''); 
const isLoadingOpd = ref(false);
const openOpd = ref(false);
const opdContainer = ref<HTMLElement | null>(null);
let debounceTimer: ReturnType<typeof setTimeout>;

// Fungsi Fetch OPD dari server
const fetchOpds = async (query: string = '') => {
    isLoadingOpd.value = true;
    try {
        const res = await fetch(`/admin/users/search-opd?q=${encodeURIComponent(query)}`);
        if (!res.ok) throw new Error('Network response was not ok');
        const data = await res.json();
        opdList.value = data;
    } catch (err) {
        console.error("Gagal load OPD", err);
        opdList.value = [];
    } finally {
        isLoadingOpd.value = false;
    }
};

// Debounce pencarian saat user mengetik
watch(searchOpdQuery, (newVal) => {
    // Jika user memilih OPD, jangan trigger pencarian baru
    if (selectedOpdName.value && newVal === selectedOpdName.value) {
        return;
    }
    
    // Reset selected jika user mengetik ulang
    form.opd_code = '';
    selectedOpdName.value = '';

    openOpd.value = true;
    clearTimeout(debounceTimer);
    isLoadingOpd.value = true;
    debounceTimer = setTimeout(() => {
        fetchOpds(newVal);
    }, 300);
});

// Saat user klik di luar area input
const handleClickOutside = (event: MouseEvent) => {
    if (opdContainer.value && !opdContainer.value.contains(event.target as Node)) {
        openOpd.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

// Saat user memilih OPD
const selectOpd = (opd: { code: string; name: string }) => {
    form.opd_code = opd.code;
    selectedOpdName.value = opd.name;
    searchOpdQuery.value = opd.name;
    openOpd.value = false;
};

// ============ Password Strength ============
const passwordStrength = computed(() => {
    const pwd = form.password;
    if (!pwd) return 0;
    let strength = 0;
    if (pwd.length >= 8) strength++;
    if (/[a-z]/.test(pwd) && /[A-Z]/.test(pwd)) strength++;
    if (/\d/.test(pwd)) strength++;
    if (/[^a-zA-Z0-9]/.test(pwd)) strength++;
    return strength;
});

const strengthMeta = computed(() => {
    const map: Record<number, { text: string; barColor: string; textColor: string; width: string }> = {
        0: { text: 'Weak', barColor: 'bg-red-500', textColor: 'text-red-500', width: '0%' },
        1: { text: 'Weak', barColor: 'bg-red-500', textColor: 'text-red-500', width: '25%' },
        2: { text: 'Fair', barColor: 'bg-yellow-500', textColor: 'text-yellow-500', width: '50%' },
        3: { text: 'Good', barColor: 'bg-blue-500', textColor: 'text-blue-500', width: '75%' },
        4: { text: 'Strong', barColor: 'bg-green-500', textColor: 'text-green-500', width: '100%' },
    };
    return map[passwordStrength.value] ?? map[0];
});

const passwordsMatch = computed(() => {
    if (!form.password_confirmation) return true;
    return form.password === form.password_confirmation;
});

// ============ Validasi ============
const isFormValid = computed(() => {
    const baseValid = form.name.length > 0 &&
        form.email.length > 0 &&
        form.roles.length > 0 &&
        form.user_type !== null;

    // Cek OPD jika pelaksana
    if (form.user_type === 'ppid_pelaksana' && form.opd_code === '') {
        return false;
    }

    // Jika password diisi, maka harus valid & cocok
    if (form.password.length > 0) {
        return baseValid && form.password.length >= 8 && passwordsMatch.value;
    }

    return baseValid;
});

// ============ Submit ============
const submit = () => {
    // Gunakan post dengan _method PUT karena ada file/state yang kompleks di masa depan
    // atau bisa tetap gunakan put jika tidak ada file upload.
    form.put(`/admin/users/${props.user.id}`, {
        onSuccess: () => {
            success('User updated successfully!');
            router.visit('/admin/users');
        },
        onError: (errors) => {
            const firstError = Object.values(errors)[0];
            if (firstError) error(firstError as string);
        },
    });
};

const handleSubmit = () => {
    confirmAction('Simpan', 'Yakin ingin memperbarui user ini?', () => submit());
};

const resetForm = () => {
    form.name = props.user.name;
    form.email = props.user.email;
    form.password = '';
    form.password_confirmation = '';
    form.roles = [...props.user.roles];
    form.user_type = props.user.user_type;
    form.opd_code = props.user.opd_code || '';
    form.clearErrors();
    
    // Reset input OPD ke data awal
    selectedOpdName.value = props.user.opd_name || '';
    searchOpdQuery.value = props.user.opd_name || '';
    openOpd.value = false;
};
</script>

<template>
    <Head title="Edit User" />

    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit User</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Update user information and roles</p>
            </div>
            <Link href="/admin/users" class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition">
                <ArrowLeft class="w-4 h-4 mr-2" />
                Back to Users
            </Link>
        </div>

        <!-- Form Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            <Heading variant="small" title="User Information" description="Update the user details below" class="mb-6" />

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <!-- Grid 2 Kolom -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
                    <!-- Kolom Kiri -->
                    <div class="space-y-6">
                        <!-- Name -->
                        <div>
                            <Label for="name" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Full Name <span class="text-red-500">*</span>
                            </Label>
                            <div class="relative group mt-1.5">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <User class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                                </div>
                                <Input id="name" v-model="form.name" type="text" required autofocus class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white" :class="[form.errors.name ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500' : 'border-gray-200 dark:border-gray-600 hover:border-gray-300']" />
                                <div v-if="form.name && !form.errors.name" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <CheckCircle class="h-5 w-5 text-green-500" />
                                </div>
                            </div>
                            <InputError class="mt-1.5 text-sm" :message="form.errors.name" />
                        </div>

                        <!-- Email -->
                        <div>
                            <Label for="email" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Email Address <span class="text-red-500">*</span>
                            </Label>
                            <div class="relative group mt-1.5">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <Mail class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition" />
                                </div>
                                <Input id="email" v-model="form.email" type="email" required class="pl-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white" :class="[form.errors.email ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500' : 'border-gray-200 dark:border-gray-600 hover:border-gray-300']" />
                                <div v-if="form.email && !form.errors.email" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <CheckCircle class="h-5 w-5 text-green-500" />
                                </div>
                            </div>
                            <InputError class="mt-1.5 text-sm" :message="form.errors.email" />
                        </div>
                    </div>

                    <!-- Kolom Kanan: Password -->
                    <div class="space-y-6">
                        <!-- Password -->
                        <div>
                            <Label for="password" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Password <span class="text-gray-400 font-normal">(opsional)</span>
                            </Label>
                            <div class="relative group mt-1.5">
                                <Input id="password" v-model="form.password" :type="showPassword ? 'text' : 'password'" placeholder="Min. 8 characters" class="pr-12 pl-4 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white" :class="[form.errors.password ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500' : 'border-gray-200 dark:border-gray-600 hover:border-gray-300']" />
                                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition">
                                    <component :is="showPassword ? EyeOff : Eye" class="h-5 w-5" />
                                </button>
                            </div>
                            <div v-if="form.password" class="mt-2 space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2 flex-1">
                                        <div class="flex-1 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full transition-all duration-300 rounded-full" :class="strengthMeta.barColor" :style="{ width: strengthMeta.width }" />
                                        </div>
                                        <span class="text-xs font-medium whitespace-nowrap" :class="strengthMeta.textColor">{{ strengthMeta.text }}</span>
                                    </div>
                                </div>
                            </div>
                            <InputError class="mt-1.5 text-sm" :message="form.errors.password" />
                        </div>

                        <!-- Password Confirmation -->
                        <div>
                            <Label for="password_confirmation" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Confirm Password
                            </Label>
                            <div class="relative group mt-1.5">
                                <Input id="password_confirmation" v-model="form.password_confirmation" :type="showPasswordConfirmation ? 'text' : 'password'" placeholder="Confirm your password" class="pr-12 pl-4 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white" :class="[form.errors.password_confirmation || (!passwordsMatch && form.password_confirmation) ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500' : 'border-gray-200 dark:border-gray-600 hover:border-gray-300']" />
                                <button type="button" @click="showPasswordConfirmation = !showPasswordConfirmation" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition">
                                    <component :is="showPasswordConfirmation ? EyeOff : Eye" class="h-5 w-5" />
                                </button>
                            </div>
                            <p v-if="form.password_confirmation && !passwordsMatch" class="mt-1.5 text-sm text-red-500">Passwords do not match</p>
                            <InputError class="mt-1.5 text-sm" :message="form.errors.password_confirmation" />
                        </div>
                    </div>
                </div>

                <!-- Tipe User & OPD -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Tipe User -->
                        <div>
                            <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 block">
                                Tipe User <span class="text-red-500">*</span>
                            </Label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="flex items-center gap-2 p-3 border-2 rounded-xl cursor-pointer transition" :class="form.user_type === 'ppid_pusat' ? 'border-purple-500 bg-purple-50 dark:bg-purple-900/20' : 'border-gray-200 dark:border-gray-600'">
                                    <input type="radio" value="ppid_pusat" v-model="form.user_type" class="w-4 h-4 text-purple-600 focus:ring-purple-500" />
                                    <ShieldCheck class="w-5 h-5" :class="form.user_type === 'ppid_pusat' ? 'text-purple-600' : 'text-gray-400'" />
                                    <span class="text-sm font-medium">PPID Pusat</span>
                                </label>
                                <label class="flex items-center gap-2 p-3 border-2 rounded-xl cursor-pointer transition" :class="form.user_type === 'ppid_pelaksana' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-gray-600'">
                                    <input type="radio" value="ppid_pelaksana" v-model="form.user_type" class="w-4 h-4 text-blue-600 focus:ring-blue-500" />
                                    <UserCog class="w-5 h-5" :class="form.user_type === 'ppid_pelaksana' ? 'text-blue-600' : 'text-gray-400'" />
                                    <span class="text-sm font-medium">PPID Pelaksana</span>
                                </label>
                            </div>
                        </div>

                        <!-- Pilih OPD (Autocomplete Input) -->
                        <div v-if="form.user_type === 'ppid_pelaksana'" ref="opdContainer" class="relative">
                            <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5 block">
                                Instansi / OPD <span class="text-red-500">*</span>
                            </Label>
                            
                            <!-- Text Box Utama -->
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                                    <Building2 class="h-5 w-5 text-gray-400" />
                                </div>
                                <Input
                                    v-model="searchOpdQuery"
                                    type="text"
                                    placeholder="Ketik nama instansi..."
                                    @focus="openOpd = true"
                                    class="pl-10 pr-10 py-3 border-2 rounded-xl transition focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none bg-white dark:bg-gray-900 text-gray-900 dark:text-white"
                                    :class="[
                                        form.errors.opd_code ? 'border-red-500 focus:ring-red-500/20 focus:border-red-500' : 'border-gray-200 dark:border-gray-600 hover:border-gray-300'
                                    ]"
                                />
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <Loader2 v-if="isLoadingOpd" class="h-4 w-4 text-gray-400 animate-spin" />
                                    <Search v-else class="h-4 w-4 text-gray-400" />
                                </div>
                            </div>

                            <!-- Dropdown List (Absolute) -->
                            <div
                                v-if="openOpd"
                                class="absolute z-50 w-full mt-1 bg-white dark:bg-gray-800 shadow-xl border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden"
                            >
                                <div class="max-h-[250px] overflow-y-auto p-1">
                                    <!-- Loading -->
                                    <div v-if="isLoadingOpd" class="p-4 text-sm text-center text-gray-500 flex items-center justify-center gap-2">
                                        Mencari instansi...
                                    </div>
                                    
                                    <!-- Data Kosong -->
                                    <div v-else-if="opdList.length === 0" class="p-4 text-sm text-center text-gray-500">
                                        Instansi tidak ditemukan.
                                    </div>
                                    
                                    <!-- Data Ada -->
                                    <div v-else class="space-y-0.5">
                                        <button
                                            v-for="opd in opdList"
                                            :key="opd.code"
                                            type="button"
                                            @click="selectOpd(opd)"
                                            class="w-full flex items-center justify-between px-3 py-2 text-sm text-left rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                                            :class="form.opd_code === opd.code ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-medium' : 'text-gray-700 dark:text-gray-300'"
                                        >
                                            <span class="truncate pr-2">{{ opd.name }}</span>
                                            <Check v-if="form.opd_code === opd.code" class="w-4 h-4 shrink-0 text-blue-600" />
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <InputError class="mt-1.5 text-sm" :message="form.errors.opd_code" />
                        </div>
                    </div>
                </div>

                <!-- Roles -->
                <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-3">
                        <Label class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2">
                            <Shield class="h-5 w-5" />
                            Assign Roles <span class="text-red-500">*</span>
                        </Label>
                        <span class="text-xs text-gray-400">{{ form.roles.length }} selected</span>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                        <label
                            v-for="role in props.roles"
                            :key="role.id"
                            class="flex items-center gap-3 p-3 border-2 rounded-xl cursor-pointer transition-all hover:scale-[1.02]"
                            :class="[form.roles.includes(role.name) ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 shadow-sm' : 'border-gray-200 dark:border-gray-600 hover:border-gray-300']"
                        >
                            <input type="checkbox" :value="role.name" v-model="form.roles" class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500 cursor-pointer" />
                            <span class="text-sm text-gray-700 dark:text-gray-300 font-medium">{{ role.name }}</span>
                        </label>
                    </div>
                    <InputError class="mt-1.5 text-sm" :message="form.errors.roles" />
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <Link href="/admin/users" class="w-full sm:w-auto px-6 py-2.5 text-center text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 rounded-xl transition font-medium text-sm">
                        Cancel
                    </Link>
                    <button type="reset" @click="resetForm" class="cursor-pointer w-full sm:w-auto px-6 py-2.5 text-center text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 hover:bg-gray-50 rounded-xl transition font-medium text-sm">
                        Reset
                    </button>
                    <Button type="submit" :disabled="form.processing || !isFormValid" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 cursor-pointer bg-linear-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-xl transition-all shadow-lg shadow-blue-500/25 disabled:opacity-50 disabled:cursor-not-allowed text-sm h-auto">
                        <Save class="w-4 h-4" />
                        {{ form.processing ? 'Updating...' : 'Update User' }}
                    </Button>
                </div>
            </form>
        </div>
    </div>
</template>

<style scoped>
* { transition: all 0.2s ease; }
input:focus { box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
.dark input { color-scheme: dark; }
</style>