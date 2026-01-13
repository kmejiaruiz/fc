<template>
    <fieldset class="fieldset">
        <legend v-if="text" class="fieldset-legend">
            {{ text }}
        </legend>
        <Field
            :as="as"
            v-model="model"
            :rules="rules"
            :name="name"
            v-slot="{ field, errorMessage }"
            class="textarea w-full"
            :placeholder="placeholder"
        >
            <input
                :id="name"
                :type="type || 'text'"
                class="input w-full"
                v-bind="field"
                :placeholder="placeholder"
                :autofocus="autofocus !== undefined ? autofocus : false"
                :class="{ 'input-error': errorMessage }"
                autocomplete="off"
            />

            <div v-if="errorMessage" class="fieldset-label text-error">{{ errorMessage }}</div>
        </Field>
    </fieldset>
</template>

<script setup lang="ts">
import { Field } from 'vee-validate';

interface Props {
    as?: string;
    type?: string;
    text?: string;
    placeholder?: string;
    name: string;
    rules?: string;
    autofocus?: boolean;
}

defineProps<Props>();
const model = defineModel<any>();
</script>
