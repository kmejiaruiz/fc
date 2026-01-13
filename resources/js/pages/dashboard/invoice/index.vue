<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputFilter from '@/components/form/InputFilter.vue';
import Paginator from '@/components/paginator.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { formatMoney } from '@/utils/format';
import { clean } from '@/utils/query-params';
import { Link, router } from '@inertiajs/vue3';
import { IconEye } from '@tabler/icons-vue';
import { watchDebounced } from '@vueuse/core';
import { ref } from 'vue';

interface Props {
    invoices: any;
    stats: any;
}

defineProps<Props>();

const urlSearchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    date: urlSearchParams.get('date') || '',
    status: urlSearchParams.get('status') || '',
    user_id: urlSearchParams.get('user_id') || '',
});

watchDebounced(
    () => queryParams.value,
    (newParams) => {
        const data = {
            ...clean(newParams),
        };

        router.get(route('dashboard.recibos.index'), data, {
            preserveState: true,
            preserveScroll: true,
            only: ['invoices'],
        });
    },
    {
        debounce: 500,
        deep: true,
    },
);
</script>

<template>
    <AppLayout title="Facturas">
        <template #action>
            <Link :href="route('dashboard.facturas.create')">
                <Btn text="Crear" />
            </Link>
        </template>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <InputFilter mode="select" text="Estado" name="status" v-model="queryParams.status">
                <option value="">Todos</option>
            </InputFilter>

            <InputFilter v-model="queryParams.date" name="date" text="Fecha" type="date" />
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

        <TheTable>
            <template #header>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Recibo No.</th>
                <th>Subtotal</th>
                <th>Descuento</th>
                <th>Total</th>
                <th>Estado</th>
                <td>Acciones</td>
            </template>
            <template #body>
                <tr v-if="!invoices.data.length">
                    <td colspan="8" class="text-center text-gray-400">No hay datos que mostrar</td>
                </tr>
                <tr v-for="item in invoices.data" :key="item.id" :class="{ 'line-through opacity-40': !item.is_valid }">
                    <td>
                        {{ item.date }}
                    </td>
                    <td>
                        {{ item.type }}
                    </td>
                    <td>{{ item.code }}</td>
                    <td>{{ formatMoney(item.subtotal, item.currency) }}</td>
                    <td>{{ formatMoney(item.discount, item.currency) }}</td>
                    <td>{{ formatMoney(item.total, item.currency) }}</td>
                    <td>
                        <span class="badge badge-neutral">
                            {{ item.status }}
                        </span>
                    </td>
                    <td>
                        <Link :href="route('dashboard.facturas.show', item.id)">
                            <IconEye />
                        </Link>
                    </td>
                </tr>
            </template>
        </TheTable>

        <Paginator
            :current="invoices.current_page"
            :prev="invoices.prev_page_url"
            :next="invoices.next_page_url"
            :pages="invoices.links.length - 2"
        />
    </AppLayout>
</template>
