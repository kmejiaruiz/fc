<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    routes: Array<{ name: string; to?: string }>;
}>();

const MAX_LENGTH = 15;
</script>

<template>
    <div class="w-full">
        <nav class="breadcrumbs mb-4 text-sm">
            <ul>
                <li v-for="(item, idx) in routes" :key="idx">
                    <Link v-if="item.to" :href="item.to">{{ item.name.slice(0, MAX_LENGTH) }}</Link>
                    <span v-else>{{ item.name.slice(0, MAX_LENGTH) }}</span>
                </li>
            </ul>
        </nav>
    </div>
</template>
