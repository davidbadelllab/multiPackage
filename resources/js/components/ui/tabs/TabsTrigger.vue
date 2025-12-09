<script setup lang="ts">
import { inject, computed } from 'vue';

const props = defineProps<{
    value: string;
}>();

const selectedValue = inject('selectedValue') as { value: string };
const updateValue = inject('updateValue') as (value: string) => void;

const isSelected = computed(() => selectedValue.value === props.value);
</script>

<template>
    <button
        type="button"
        role="tab"
        :aria-selected="isSelected"
        @click="updateValue(value)"
        class="inline-flex items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50"
        :class="[
            isSelected
                ? 'bg-background text-foreground shadow-sm'
                : 'text-muted-foreground hover:bg-muted hover:text-foreground',
        ]"
    >
        <slot />
    </button>
</template>
