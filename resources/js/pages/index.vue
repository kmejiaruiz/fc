<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';

defineProps<{
    stats: any;
}>();
</script>

<template>
    <AppLayout title="Inicio">
        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <div v-for="(item, index) in stats" :key="index" class="stats bg-white shadow">
                <div class="stat">
                    <div class="stat-title">
                        {{ item.title }}
                    </div>
                    <div class="stat-value text-base">
                        {{ item.value }}
                    </div>
                    <div v-if="item.description" class="stat-desc">
                        {{ item.description }}
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
