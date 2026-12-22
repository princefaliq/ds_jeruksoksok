<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'; // Ganti Form dengan useForm
import { ref, onMounted, nextTick } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Log in to your account',
        description: 'Enter your email and password below to log in',
    },
});

const props = defineProps<{
    status?: string;
    canResetPassword: boolean;
    recaptchaSiteKey: string;
}>();

// Gunakan useForm agar lebih mudah memanipulasi state sebelum submit
const form = useForm({
    email: '',
    password: '',
    remember: false,
    'g-recaptcha-response': '',
});

const isRecaptchaReady = ref(false);

// Callback saat Google sukses memverifikasi user
const onRecaptchaSuccess = (token: string) => {
    form['g-recaptcha-response'] = token;
    
    // Setelah token didapat, baru kirim form ke backend
    form.post(store().url, {
        onFinish: () => {
            // Reset token setelah selesai agar tidak "timeout-or-duplicate" jika gagal login
            form['g-recaptcha-response'] = '';
            if (window.grecaptcha) {
                window.grecaptcha.reset();
            }
        }
    });
};

onMounted(() => {
    nextTick(() => {
        const scriptId = 'recaptcha-script';
        let script = document.getElementById(scriptId) as HTMLScriptElement;

        if (!script) {
            script = document.createElement('script');
            script.id = scriptId;
            script.src = 'https://www.google.com/recaptcha/api.js?render=explicit';
            script.async = true;
            script.defer = true;
            document.head.appendChild(script);
        }

        const renderRecaptcha = () => {
            if (window.grecaptcha && window.grecaptcha.render) {
                window.grecaptcha.ready(() => {
                    const container = document.getElementById('recaptcha-container');
                    if (container && !container.hasChildNodes()) {
                        window.grecaptcha.render('recaptcha-container', {
                            sitekey: props.recaptchaSiteKey,
                            size: 'invisible',
                            callback: onRecaptchaSuccess,
                        });
                        isRecaptchaReady.value = true;
                    }
                });
            } else {
                setTimeout(renderRecaptcha, 500);
            }
        };
        
        renderRecaptcha();
    });
});

const handleSubmit = () => {
    if (isRecaptchaReady.value && window.grecaptcha) {
        // 1. Minta token ke Google
        window.grecaptcha.execute();
        // 2. Alur akan berlanjut ke onRecaptchaSuccess setelah token didapat
    } else {
        alert('Sistem keamanan (reCAPTCHA) belum siap. Silakan refresh halaman.');
    }
};
</script>

<template>
    <Head title="Log in" />

    <div v-if="status" class="mb-4 text-center text-sm font-medium text-green-600">
        {{ status }}
    </div>

    <!-- Container reCAPTCHA -->
    <div id="recaptcha-container"></div>

    <form @submit.prevent="handleSubmit" class="flex flex-col gap-6">
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="email">Email address</Label>
                <Input
                    id="email"
                    type="email"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="email@example.com"
                />
                <InputError :message="form.errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label for="password">Password</Label>
                    <TextLink v-if="canResetPassword" :href="request()" class="text-sm">
                        Forgot your password?
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    placeholder="Password"
                />
                <InputError :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <Label for="remember" class="flex items-center space-x-3">
                    <Checkbox id="remember" v-model:checked="form.remember" />
                    <span>Remember me</span>
                </Label>
            </div>

            <Button type="submit" class="mt-4 w-full" :disabled="form.processing">
                <Spinner v-if="form.processing" />
                Log in
            </Button>
        </div>
    </form>
</template>