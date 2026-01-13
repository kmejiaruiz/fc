<template>
    <fieldset class="fieldset">
        <legend class="fieldset-legend">
            {{ text }}
        </legend>
        <Field v-model="model" :rules="rules" :name="name" v-slot="{ field, errorMessage }">
            <select
                class="select w-full"
                :class="{ 'input-error': errorMessage }"
                v-bind="field"
                :autofocus="autofocus !== undefined ? autofocus : false"
            >
                <slot />
            </select>

            <div v-if="errorMessage" class="fieldset-label text-error">{{ errorMessage }}</div>
        </Field>
    </fieldset>
</template>

<script setup lang="ts">
import { Field } from 'vee-validate';

interface Props {
    text: string;
    name: string;
    rules?: string;
    autofocus?: boolean;
}

defineProps<Props>();
const model = defineModel<any>();
</script>
