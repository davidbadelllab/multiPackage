<script setup lang="ts">
import { ref } from 'vue';
import { Tabs, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { useAppearance } from '@/composables/useAppearance';

const { theme, setTheme } = useAppearance();

const themes = [
    {
        value: 'light',
        label: 'Light',
    },
    {
        value: 'dark',
        label: 'Dark',
    },
    {
        value: 'system',
        label: 'System',
    },
];
</script>

<template>
    <div class="space-y-4">
        <div class="space-y-2">
            <h3 class="text-sm font-medium">Theme</h3>
            <p class="text-sm text-muted-foreground">Select the theme for the dashboard.</p>
        </div>

        <Tabs :default-value="theme" @update:model-value="setTheme">
            <TabsList class="grid w-full grid-cols-3">
                <TabsTrigger v-for="t in themes" :key="t.value" :value="t.value">
                    {{ t.label }}
                </TabsTrigger>
            </TabsList>
        </Tabs>
    </div>
</template>
