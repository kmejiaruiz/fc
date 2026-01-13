<script setup lang="ts">
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { format } from '@formkit/tempo';

interface Props {
    activity: any;
}

defineProps<Props>();
</script>

<template>
    <AppLayout title="Actividad">
        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <TheTable>
                <template #body>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">ID</td>
                        <td>{{ activity.id }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Nombre</td>
                        <td>{{ activity.log_name }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Descripcion</td>
                        <td>{{ activity.description }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Evento</td>
                        <td>{{ activity.event }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Propiedades</td>
                        <td>
                            <pre>{{ activity.properties }}</pre>
                        </td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Por</td>
                        <td>
                            <pre>{{ activity.causer }}</pre>
                        </td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Subject</td>
                        <td>
                            <pre>{{ activity.subject }}</pre>
                        </td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Fecha</td>
                        <td>{{ format(activity.created_at, { date: 'full', time: 'short' }) }}</td>
                    </tr>
                </template>
            </TheTable>
        </div>
    </AppLayout>
</template>
