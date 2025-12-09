<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { onMounted, onBeforeUnmount } from 'vue';
import Hero from '../components/Hero.vue';
import Features from '../components/Features.vue';
import HowItWorks from '../components/HowItWorks.vue';
import Testimonials from '../components/Testimonials.vue';
import Pricing from '../components/Pricing.vue';
import Footer from '../components/Footer.vue';

// Add logout functionality
const logout = () => {
    router.post(route('logout'));
};

// Add proper lifecycle hooks to handle component mounting
onMounted(() => {
    // Any initialization code if needed
});

onBeforeUnmount(() => {
    // Cleanup code if needed
});
</script>

<template>
    <Head title="MultiPackage - Entrega de paquetes simplificada">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div class="min-h-screen bg-[#FDFDFC] text-gray-900 dark:bg-gray-950 dark:text-white">
        <!-- Header/Navigation -->
        <header class="w-full border-b border-gray-100 bg-white/80 py-4 backdrop-blur dark:border-gray-800 dark:bg-gray-900/80">
            <div class="container mx-auto flex items-center justify-between px-4 sm:px-6 lg:px-8">
                <!-- Logo -->
                <div class="flex items-center">
                    <svg class="h-8 w-8 text-orange-500" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L4 6V18L12 22L20 18V6L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="currentColor" fill-opacity="0.2"/>
                        <path d="M4 6L12 10L20 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 10V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="ml-2 text-xl font-bold">MultiPackage</span>
                </div>
                
                <!-- Navigation Links -->
                <div class="hidden space-x-8 md:flex">
                    <a href="#features" class="text-gray-600 transition hover:text-orange-500 dark:text-gray-300 dark:hover:text-orange-400">Características</a>
                    <a href="#how-it-works" class="text-gray-600 transition hover:text-orange-500 dark:text-gray-300 dark:hover:text-orange-400">Cómo Funciona</a>
                    <a href="#pricing" class="text-gray-600 transition hover:text-orange-500 dark:text-gray-300 dark:hover:text-orange-400">Precios</a>
                </div>
                
                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    <template v-if="$page.props.auth.user">
                        <Link
                            :href="route('dashboard')"
                            class="rounded-md bg-orange-500 px-4 py-2 font-medium text-white transition hover:bg-orange-600"
                        >
                            Dashboard
                        </Link>
                        <!-- Add logout button -->
                        <button
                            @click="logout"
                            class="text-gray-600 transition hover:text-orange-500 dark:text-gray-300 dark:hover:text-orange-400"
                        >
                            Cerrar Sesión
                        </button>
                    </template>
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="text-gray-600 transition hover:text-orange-500 dark:text-gray-300 dark:hover:text-orange-400"
                        >
                            Iniciar Sesión
                        </Link>
                        <Link
                            :href="route('register')"
                            class="rounded-md bg-orange-500 px-4 py-2 font-medium text-white transition hover:bg-orange-600"
                        >
                            Registrarse
                        </Link>
                    </template>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <Hero />
            <Features />
            <HowItWorks />
            <Testimonials />
            <Pricing />
        </main>

        <Footer />
    </div>
</template>