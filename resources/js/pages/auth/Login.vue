<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle, Mail, Lock } from 'lucide-vue-next';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <AuthBase title="Bienvenido de nuevo" description="Ingresa tus credenciales para acceder a tu cuenta">
        <Head title="Iniciar sesión" />

        <div v-if="status" class="mb-6 rounded-md bg-green-50 p-4 text-center text-sm font-medium text-green-600 dark:bg-green-900/20 dark:text-green-400">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="email" class="text-sm font-medium">Correo electrónico</Label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <Mail class="h-5 w-5 text-gray-400" />
                        </div>
                        <Input
                            id="email"
                            type="email"
                            required
                            autofocus
                            :tabindex="1"
                            autocomplete="email"
                            v-model="form.email"
                            placeholder="correo@ejemplo.com"
                            class="pl-10"
                        />
                    </div>
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <div class="flex items-center justify-between">
                        <Label for="password" class="text-sm font-medium">Contraseña</Label>
                        <TextLink v-if="canResetPassword" :href="route('password.request')" class="text-xs font-medium text-orange-500 hover:text-orange-600 dark:text-orange-400 dark:hover:text-orange-300" :tabindex="5">
                            ¿Olvidaste tu contraseña?
                        </TextLink>
                    </div>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <Lock class="h-5 w-5 text-gray-400" />
                        </div>
                        <Input
                            id="password"
                            type="password"
                            required
                            :tabindex="2"
                            autocomplete="current-password"
                            v-model="form.password"
                            placeholder="Contraseña"
                            class="pl-10"
                        />
                    </div>
                    <InputError :message="form.errors.password" />
                </div>

                <div class="flex items-center justify-between" :tabindex="3">
                    <Label for="remember" class="flex items-center space-x-3 text-sm">
                        <Checkbox id="remember" v-model:checked="form.remember" :tabindex="4" />
                        <span>Recordarme</span>
                    </Label>
                </div>

                <Button 
                    type="submit" 
                    class="mt-4 w-full bg-orange-500 py-6 text-white hover:bg-orange-600 dark:bg-orange-600 dark:hover:bg-orange-700" 
                    :tabindex="4" 
                    :disabled="form.processing"
                >
                    <LoaderCircle v-if="form.processing" class="mr-2 h-5 w-5 animate-spin" />
                    {{ form.processing ? 'Iniciando sesión...' : 'Iniciar sesión' }}
                </Button>
            </div>

            <div class="relative mt-2">
                <div class="absolute inset-0 flex items-center">
                    <span class="w-full border-t border-gray-200 dark:border-gray-700"></span>
                </div>
                <div class="relative flex justify-center text-xs">
                    <span class="bg-white px-2 text-gray-500 dark:bg-gray-900 dark:text-gray-400">o continúa con</span>
                </div>
            </div>

            <div class="mt-2 grid grid-cols-2 gap-3">
                <button type="button" class="flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                    <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.545, 10.239v3.821h5.445c-0.643, 2.5-2.4, 4.308-5.445, 4.308a6.084, 6.084, 0, 0, 1-6.061-6.068, 6.083, 6.083, 0, 0, 1, 6.061-6.069c1.654, 0, 3.145, 0.604, 4.307, 1.593l2.935-2.878c-1.93-1.741-4.439-2.798-7.242-2.798-5.965, 0-10.828, 4.83-10.828, 10.152S6.58, 22.501, 12.545, 22.501c6.064, 0, 10.089-4.157, 10.089-10.102, 0-0.851-0.096-1.669-0.267-2.468H12.545z" />
                    </svg>
                    Google
                </button>
                <button type="button" class="flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                    <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M22.675, 0H1.325C0.593, 0, 0, 0.593, 0, 1.325v21.351C0, 23.407, 0.593, 24, 1.325, 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1, 1.893-4.788, 4.659-4.788, 1.325, 0, 2.463, 0.099, 2.795, 0.143v3.24l-1.918, 0.001c-1.504, 0-1.795, 0.715-1.795, 1.763v2.313h3.587l-0.467, 3.622h-3.12V24h6.116c0.73, 0, 1.323-0.593, 1.323-1.325V1.325C24, 0.593, 23.407, 0, 22.675, 0" />
                    </svg>
                    Facebook
                </button>
            </div>

            <!-- <div class="mt-4 text-center text-sm text-gray-500 dark:text-gray-400">
                ¿No tienes una cuenta?
                <TextLink :href="route('register')" class="font-medium text-orange-500 hover:text-orange-600 dark:text-orange-400 dark:hover:text-orange-300" :tabindex="5">Registrarse</TextLink>
            </div> -->
        </form>
    </AuthBase>
</template>
