<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import Paginator from '@/components/paginator.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { format } from '@formkit/tempo';
import { Link } from '@inertiajs/vue3';

interface Props {
    logs: any;
}

defineProps<Props>();
</script>

<template>
    <AppLayout title="Actividad">
        <TheTable>
            <template #header>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripcion</th>
                <th>Evento</th>
                <th>Por</th>
                <th>Fecha</th>
                <td>Acciones</td>
            </template>
            <template #body>
                <tr v-if="!logs.data.length">
                    <td colspan="6" class="text-center text-gray-400">No hay datos que mostrar</td>
                </tr>
                <tr v-for="item in logs.data" :key="item.id">
                    <td>
                        {{ item.id }}
                    </td>
                    <td>
                        {{ item.log_name }}
                    </td>
                    <td>
                        {{ item.description }}
                    </td>
                    <td>
                        {{ item.event }}
                    </td>
                    <td>
                        {{ item.causer ? item.causer.name : 'Sistema' }}
                    </td>
                    <td>
                        {{ format(item.created_at, { date: 'short', time: 'short' }) }}
                    </td>
                    <td>
                        <Link :href="route('dashboard.activity.show', item.id)">
                            <Btn text="Detalles" />
                        </Link>
                    </td>
                </tr>
            </template>
        </TheTable>

        <Paginator :current="logs.current_page" :prev="logs.prev_page_url" :next="logs.next_page_url" :pages="logs.links.length - 2" />
    </AppLayout>
</template>
