<script setup lang="ts">
import Breadcrumbs from './Breadcrumbs.vue';
import { SidebarTrigger } from '../components/ui/sidebar';
import type { BreadcrumbItemType } from '../types';
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { Bell } from 'lucide-vue-next';

defineProps<{
    breadcrumbs?: BreadcrumbItemType[];
}>();

const searchQuery = ref('');
const showNotifications = ref(false);

const handleSearch = () => {
    if (!searchQuery.value) return;
    
    // Navigate to the appropriate view based on the search query
    const query = searchQuery.value.toLowerCase();
    if (query.includes('user')) {
        router.get('/users');
    } else if (query.includes('company')) {
        router.get('/companies');
    } else if (query.includes('role')) {
        router.get('/roles');
    } else if (query.includes('package')) {
        router.get('/packages');
    } else {
        router.get('/dashboard');
    }
};

// Reset search when route changes
watch(() => window.location.pathname, () => {
    searchQuery.value = '';
});
</script>

<template>
    <header
        class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-sidebar-border/70 px-6 transition-[width,height] ease-linear group-has-[[data-collapsible=icon]]/sidebar-wrapper:h-12 md:px-4"
    >
        <div class="flex items-center gap-2">
            <SidebarTrigger class="-ml-1" />
            <template v-if="breadcrumbs && breadcrumbs.length > 0">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </template>
        </div>

        <div class="flex items-center gap-4">
            <!-- Search Bar -->
            <div class="relative">
                <input
                    type="text"
                    v-model="searchQuery"
                    @keyup.enter="handleSearch"
                    placeholder="Buscar..."
                    class="w-64 rounded-md border border-gray-200 bg-white px-4 py-2 text-sm focus:border-orange-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800"
                />
            </div>

            <!-- Notifications -->
            <div class="relative">
                <button
                    @click="showNotifications = !showNotifications"
                    class="relative flex h-10 w-10 items-center justify-center rounded-full hover:bg-gray-100 dark:hover:bg-gray-800"
                >
                    <Bell class="h-5 w-5" />
                    <span class="absolute right-1 top-1 h-2 w-2 rounded-full bg-orange-500"></span>
                </button>

                <!-- Notifications Dropdown -->
                <div
                    v-if="showNotifications"
                    class="absolute right-0 top-12 w-80 rounded-md border border-gray-200 bg-white p-4 shadow-lg dark:border-gray-700 dark:bg-gray-800 z-50"
                >
                    <h3 class="mb-2 font-semibold">Notificaciones</h3>
                    <div class="space-y-2">
                        <div class="rounded-md bg-gray-50 p-3 dark:bg-gray-700">
                            <p class="text-sm">Nuevo paquete registrado</p>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Hace 5 minutos</span>
                        </div>
                        <div class="rounded-md bg-gray-50 p-3 dark:bg-gray-700">
                            <p class="text-sm">Entrega completada</p>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Hace 1 hora</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>
