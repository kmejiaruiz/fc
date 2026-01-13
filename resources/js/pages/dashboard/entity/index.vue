<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputFilter from '@/components/form/InputFilter.vue';
import Paginator from '@/components/paginator.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { IEntity, Paginated } from '@/types';
import { clean } from '@/utils/query-params';
import { Link, router } from '@inertiajs/vue3';
import { IconEdit, IconEye } from '@tabler/icons-vue';
import { watchDebounced } from '@vueuse/core';
import { ref } from 'vue';

interface Props {
    entities: Paginated<IEntity>;
    stats: any;
}

defineProps<Props>();

const urlSearchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    status: urlSearchParams.get('status') || '',
    identification_number: urlSearchParams.get('identification_number') || '',
    phone: urlSearchParams.get('phone') || '',
    name: urlSearchParams.get('name') || '',
});

watchDebounced(
    () => queryParams.value,
    (newParams) => {
        router.get(
            route('dashboard.entidades.index'),
            {
                ...clean(newParams),
            },
            {
                preserveState: true,
                preserveScroll: true,
            },
        );
    },
    {
        debounce: 500,
        deep: true,
    },
);
</script>

<template>
    <AppLayout title="Entidades">
        <template #action>
            <Link :href="route('dashboard.entidades.create')">
                <Btn text="Crear" />
            </Link>
        </template>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <InputFilter v-model="queryParams.name" name="name" text="Nombre" placeholder="ej. Kenet Picado" type="search" />
        </div>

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

        <div>
            <TheTable>
                <template #header>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Roles</th>
                    <th>Identificación</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </template>
                <template #body>
                    <tr v-if="entities.data.length === 0">
                        <td colspan="6" class="text-center text-gray-400">No hay datos que mostrar</td>
                    </tr>
                    <tr v-for="(item, index) in entities.data" :key="index" class="hover:bg-gray-50">
                        <td>
                            {{ item.name }}
                        </td>
                        <td>{{ item.type }}</td>
                        <td>
                            {{ item.roles.map((role) => role.name).join(', ') }}
                        </td>
                        <td>
                            <span v-if="item.identification_type"> {{ item.identification_type }}: {{ item.identification_number }} </span>
                        </td>
                        <td>{{ item.email }}</td>
                        <td>
                            <div class="flex items-center gap-4">
                                <Link :href="route('dashboard.entidades.show', item.id)"><IconEye /></Link>
                                <Link :href="route('dashboard.entidades.edit', item.id)"><IconEdit /></Link>
                            </div>
                        </td>
                    </tr>
                </template>
            </TheTable>
        </div>

        <Paginator
            :current="entities.current_page"
            :prev="entities.prev_page_url"
            :next="entities.next_page_url"
            :pages="entities?.links.length - 2"
        />
    </AppLayout>
</template>
