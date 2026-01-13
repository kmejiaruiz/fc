<template>
    <fieldset class="fieldset">
        <legend v-if="text" class="fieldset-legend">
            {{ text }}
        </legend>

        <select v-if="mode === 'select'" v-model="model" class="select w-full" v-bind="attrs">
            <slot />
        </select>

        <input v-else v-model="model" :type="type || 'search'" class="input w-full" v-bind="attrs" />
    </fieldset>
</template>

<script setup lang="ts">
import { useAttrs } from 'vue';

interface Props {
    name: string;
    mode?: 'input' | 'select';
    type?: string;
    text?: string;
}

defineProps<Props>();
const attrs = useAttrs();
const model = defineModel<any>();
</script>
