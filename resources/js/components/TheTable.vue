<script setup lang="ts">
interface Props {
    isFixed?: boolean;
}

defineProps<Props>();
</script>

<template>
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="table" :class="{ 'table-fixed': isFixed }">
            <thead>
                <tr>
                    <slot name="header" />
                </tr>
            </thead>
            <tbody>
                <slot name="body" />
            </tbody>
        </table>
    </div>
</template>
