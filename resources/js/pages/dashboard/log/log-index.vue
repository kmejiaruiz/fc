<script setup lang="ts">
import SelectForm from '@/components/form/SelectForm.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

interface Props {
    files: any;
    content: any;
}

defineProps<Props>();

const searchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    file: searchParams.get('file') || '',
});

watch(
    () => queryParams.value.file,
    (file) => {
        router.get(
            route('dashboard.logs.index'),
            {
                file,
            },
            {
                preserveScroll: true,
                preserveState: true,
            },
        );
    },
);
</script>

<template>
    <AppLayout title="Logs">
        <div class="mb-8 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <SelectForm text="Archivos" v-model="queryParams.file" name="file">
                <option value="">Seleccionar archivo</option>
                <option v-for="item in files" :value="item" :key="item">
                    {{ item }}
                </option>
            </SelectForm>
        </div>

        <div class="bg-neutral max-h-[600px] w-full overflow-auto rounded-xl p-4 text-sm text-white">
            <pre>{{ content ?? 'No hay contenido que mostrar' }}</pre>
        </div>
    </AppLayout>
</template>
