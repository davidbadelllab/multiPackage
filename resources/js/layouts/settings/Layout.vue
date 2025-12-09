<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { User, Lock, Palette } from 'lucide-vue-next';

const items = [
    {
        title: 'Profile',
        href: '/settings/profile',
        icon: User,
    },
    {
        title: 'Password',
        href: '/settings/password',
        icon: Lock,
    },
    {
        title: 'Appearance',
        href: '/settings/appearance',
        icon: Palette,
    },
];
</script>

<template>
    <div class="grid gap-6 md:grid-cols-[200px_1fr]">
        <nav class="flex flex-col space-y-1">
            <Link
                v-for="item in items"
                :key="item.href"
                :href="item.href"
                class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors"
                :class="[
                    route().current(item.href.replace('/settings/', '') + '*')
                        ? 'bg-accent text-accent-foreground'
                        : 'hover:bg-accent hover:text-accent-foreground',
                ]"
            >
                <component :is="item.icon" class="h-4 w-4" />
                {{ item.title }}
            </Link>
        </nav>

        <div class="space-y-6">
            <slot />
        </div>
    </div>
</template>
