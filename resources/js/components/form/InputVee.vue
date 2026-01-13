<template>
    <fieldset class="fieldset">
        <legend v-if="text" class="fieldset-legend">
            {{ text }}
        </legend>

        <Field :name="name" :rules="rules" v-slot="{ field, errors }">
            <textarea
                v-if="mode === 'textarea'"
                v-bind="{ ...field, ...attrs }"
                class="textarea w-full"
                :class="{ 'textarea-error': errors.length }"
            />

            <select v-else-if="mode === 'select'" v-bind="{ ...field, ...attrs }" class="select w-full">
                <slot />
            </select>

            <input v-else v-bind="{ ...field, ...attrs }" :type="type || 'text'" class="input w-full" :id="name" />
        </Field>

        <ErrorMessage :name="name" class="fieldset-label text-error" />
    </fieldset>
</template>

<script setup lang="ts">
import { ErrorMessage, Field } from 'vee-validate';
import { useAttrs } from 'vue';

interface Props {
    name: string;
    rules?: string;
    mode?: 'input' | 'select' | 'textarea';
    type?: string;
    text?: string;
}

defineProps<Props>();
const attrs = useAttrs();
</script>
