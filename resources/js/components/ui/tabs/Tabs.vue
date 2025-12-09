<script setup lang="ts">
import { provide, ref } from 'vue';

const props = defineProps<{
    defaultValue?: string;
    modelValue?: string;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const selectedValue = ref(props.modelValue || props.defaultValue);

provide('selectedValue', selectedValue);
provide('updateValue', (value: string) => {
    selectedValue.value = value;
    emit('update:modelValue', value);
});
</script>

<template>
    <div class="space-y-2">
        <slot />
    </div>
</template>
