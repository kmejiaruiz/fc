<template>
    <button :type="type || 'button'" class="btn min-w-26" :class="{ 'btn-neutral': !isSecondary, 'btn-error': isError }" :disabled="loading">
        <span v-if="loading" class="loading loading-spinner loading-xs"></span>
        <span v-else>{{ text }}</span>
    </button>
</template>

<script setup lang="ts">
defineProps<{
    text: string;
    type?: 'button' | 'submit' | 'reset';
    loading?: boolean;
    isSecondary?: boolean;
    isError?: boolean;
}>();
</script>
