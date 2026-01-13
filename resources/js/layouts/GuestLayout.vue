<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';

interface Props {
    title: string;
}

defineProps<Props>();
const page = usePage();
</script>

<template>
    <div class="grid min-h-screen w-full grid-cols-1 place-items-center">
        <div class="w-full max-w-md rounded-lg bg-white px-6 py-0">
            <Head :title="title" />

            <div class="mb-4 flex flex-col items-center justify-center">
                <h1 class="text-base font-bold uppercase">
                    {{ page.props.name }}
                </h1>
            </div>

            <slot />
        </div>

        <div class="flex flex-col gap-4">
            <div class="text-center text-sm text-gray-400">
                Desarrollado por
                <br />
                <a href="https://strain-team.com/" target="_blank" class="text-neutral"> StrainTeam Developers </a>
            </div>
        </div>
    </div>
</template>
