<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { IEntity } from '@/types';

interface Props {
    entity: IEntity;
}

defineProps<Props>();
</script>

<template>
    <AppLayout title="Detalles">
        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <TheTable>
                <template #body>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Nombre</td>
                        <td>{{ entity?.name }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Tipo</td>
                        <td>{{ entity.type }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Roles</td>
                        <td>{{ entity.roles?.map((role) => role.name).join(', ') }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Identificación</td>
                        <td>
                            <span v-if="entity.identification_type"> {{ entity.identification_type }}: {{ entity.identification_number }} </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Correo</td>
                        <td>{{ entity.email || '-' }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Teléfono</td>
                        <td>{{ entity.phone || '-' }}</td>
                    </tr>
                    <tr>
                        <td class="border-r border-gray-200 text-gray-400">Dirección</td>
                        <td>{{ entity.address || '-' }}</td>
                    </tr>
                </template>
            </TheTable>
        </div>

        <div class="mb-6">
            <div class="mb-6 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold">Relacion</h2>
                <Btn text="Nuevo" />
            </div>

            <div class="hidden md:block">
                <TheTable>
                    <template #header>
                        <th>Aprob.</th>
                        <th>Estado</th>
                        <th>Período</th>
                    </template>
                    <template #body>
                        <tr>
                            <td colspan="3">Invoices</td>
                        </tr>
                    </template>
                </TheTable>
            </div>
        </div>
    </AppLayout>
</template>
