<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import Paginator from '@/components/paginator.vue';
import TheTable from '@/components/TheTable.vue';
import useAuth from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import { clean } from '@/utils/query-params';
import toast from '@/utils/toast';
import { format } from '@formkit/tempo';
import { Link, router } from '@inertiajs/vue3';
import { IconTrash } from '@tabler/icons-vue';
import { watchDebounced } from '@vueuse/core';
import { ref } from 'vue';

interface Props {
    cashCounts: any;
}

const { can } = useAuth();

defineProps<Props>();

const urlSearchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    from: urlSearchParams.get('from') || '',
});

watchDebounced(
    () => queryParams.value,
    (newParams) => {
        router.get(
            route('dashboard.cash-count.index'),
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

function confirmDelete(id: number) {
    if (confirm('¿Estás seguro de que deseas eliminar este arqueo?')) {
        router.delete(route('dashboard.cash-count.destroy', id), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                toast.success('Arqueo eliminado correctamente');
            },
            onError: (response) => {
                toast.error(Object.values(response)[0]);
            },
        });
    }
}
</script>

<template>
    <AppLayout title="Arqueos">
        <template #action>
            <Link v-if="can('CREAR ARQUEO')" :href="route('dashboard.cash-count.create')">
                <Btn text="Nuevo" />
            </Link>
        </template>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <InputForm v-model="queryParams.from" name="from" text="Desde" type="datetime-local" />
        </div>

        <div class="hidden md:block">
            <TheTable>
                <template #header>
                    <th>Desde</th>
                    <th>Hasta</th>
                    <th>Total a arquear</th>
                    <th>Total arqueado</th>
                    <th>Diferencia</th>
                    <th>Realizado a</th>
                    <th>Realizado por</th>
                    <th>Acciones</th>
                </template>
                <template #body>
                    <tr v-if="cashCounts.data.length === 0">
                        <td colspan="8" class="text-center text-gray-400">No hay datos que mostrar</td>
                    </tr>
                    <tr v-for="(item, index) in cashCounts.data" :key="index" class="hover:bg-gray-50">
                        <td>
                            {{ format(item.from, { date: 'short', time: 'short' }) }}
                        </td>
                        <td>
                            {{ format(item.to, { date: 'short', time: 'short' }) }}
                        </td>
                        <td>{{ item.formatted.total_to_pay }}</td>
                        <td>{{ item.formatted.total_paid }}</td>
                        <td>{{ item.formatted.difference }}</td>
                        <td>{{ item.user?.name }}</td>
                        <td>{{ item.creator?.name }}</td>
                        <td>
                            <div v-if="can('DESCARGAR ARQUEO')" class="flex w-full items-center gap-6">
                                <button v-if="can('ELIMINAR ARQUEO')" type="button" class="cursor-pointer" @click="confirmDelete(item.id)">
                                    <IconTrash />
                                </button>
                                <a :href="route('dashboard.cash-count.show', item.id)">
                                    <Btn text="PDF" />
                                </a>
                            </div>
                        </td>
                    </tr>
                </template>
            </TheTable>
        </div>

        <div class="block md:hidden">
            <div v-if="!cashCounts.data.length" class="text-center text-gray-400">No hay datos que mostrar</div>
            <div v-else class="flex flex-col gap-3">
                <div v-for="item in cashCounts.data" :key="item.id" class="card bg-white shadow">
                    <div class="card-body p-4">
                        <div class="card-title mb-2 w-full text-right">
                            <div class="flex w-full items-center justify-between">
                                <span class="font-semibold">#{{ item.code }}</span>
                                <span class="font-semibold">{{ item.formatted.total_paid }}</span>
                            </div>
                        </div>

                        <div v-if="item.notes" class="mb-2 text-gray-400">
                            {{ item.notes }}
                        </div>

                        <div class="mb-2 flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-400">Desde</span>
                                <span>{{ format(item.from, { date: 'short', time: 'short' }) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-400">Hasta</span>
                                <span>{{ format(item.to, { date: 'short', time: 'short' }) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-400">Realizado a</span>
                                <span>{{ item.user?.name }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-400">Realizado por</span>
                                <span>{{ item.creator.name }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-400">Total a arquear</span>
                                <span class="font-bold">{{ item.formatted.total_to_pay }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-400">Total arqueado</span>
                                <span class="font-bold">{{ item.formatted.total_paid }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-400">Diferencia</span>
                                <span class="font-bold">{{ item.formatted.difference }} </span>
                            </div>
                        </div>

                        <div v-if="can('DESCARGAR ARQUEO')" class="card-actions flex items-center justify-end gap-6">
                            <button v-if="can('ELIMINAR ARQUEO')" type="button" class="cursor-pointer" @click="confirmDelete(item.id)">
                                <IconTrash />
                            </button>
                            <a :href="route('dashboard.cash-count.show', item.id)">
                                <Btn text="PDF" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Paginator
            :current="cashCounts.current_page"
            :prev="cashCounts.prev_page_url"
            :next="cashCounts.next_page_url"
            :pages="cashCounts.links.length - 2"
        />
    </AppLayout>
</template>
