<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import SelectForm from '@/components/form/SelectForm.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { clean } from '@/utils/query-params';
import toast from '@/utils/toast';
import { Link, router, useForm } from '@inertiajs/vue3';
import { watchDebounced } from '@vueuse/core';
import { Form } from 'vee-validate';
import { computed, ref } from 'vue';

interface Props {
    users: Array<{ id: number; name: string }>;
    payments?: any;
    denominations: any;
}

const props = defineProps<Props>();

const urlSearchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    from: urlSearchParams.get('from') || '',
    to: urlSearchParams.get('to') || '',
    user_id: urlSearchParams.get('user_id') || '',
});

const form = useForm({
    from: '',
    to: '',
    user_id: '',
    total_to_pay: 0,
    total_paid: 0,
    payments_count: 0,
    denominations: [],
    notes: '',
});

watchDebounced(
    () => queryParams.value,
    (value) => {
        router.get(
            route('dashboard.cash-count.create'),
            {
                ...clean(value),
            },
            {
                preserveState: true,
                preserveScroll: true,
                only: ['payments'],
            },
        );
    },
    {
        debounce: 500,
        deep: true,
    },
);

const submit = () => {
    form.denominations = props.denominations.flat();
    form.user_id = queryParams.value.user_id;
    form.from = queryParams.value.from;
    form.to = queryParams.value.to;
    form.total_to_pay = props.payments?.total || 0;
    form.total_paid = totalPaid.value;
    form.payments_count = props.payments?.count || 0;

    form.post(route('dashboard.cash-count.store'), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => toast.success('Guardado'),
        onError: (response) => toast.error(Object.values(response)[0]),
    });
};

const totalPaid = computed(() => {
    return props.denominations.reduce((sum: number, group: any) => {
        return sum + group.reduce((groupSum: number, item: any) => groupSum + item.amount * item.quantity, 0);
    }, 0);
});
</script>

<template>
    <AppLayout title="Crear arqueo">
        <Form @submit="submit">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div>
                    <div class="rounded-lg bg-white px-6 py-10 shadow">
                        <div class="flex flex-col gap-4">
                            <InputForm v-model="queryParams.from" name="from" text="Desde" rules="required" type="datetime-local" />
                            <InputForm v-model="queryParams.to" name="to" text="Hasta" rules="required" type="datetime-local" />
                            <SelectForm text="Usuario" name="usuario" v-model="queryParams.user_id">
                                <option value="">Seleccione el colaborador a arquear</option>
                                <option v-for="user in users" :key="user.id" :value="user.id">
                                    {{ user.name }}
                                </option>
                            </SelectForm>
                            <InputForm as="textarea" v-model="form.notes" name="notas" text="Notas" placeholder="ej. Notas del arqueo" />
                            <div class="mt-2 font-bold">Total a arquear: C${{ payments?.total.toLocaleString() || 0 }}</div>
                            <div class="font-bold">Cantidad de pagos: {{ payments?.count || 0 }}</div>
                            <div class="font-bold">Total arqueado: C${{ totalPaid.toLocaleString() }}</div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-4">
                    <TheTable v-for="(group, index) in denominations" :key="index" is-fixed>
                        <template #header>
                            <th>Denominación</th>
                            <th>Cantidad</th>
                            <th>Total</th>
                        </template>
                        <template #body>
                            <tr v-for="(value, key) in group" :key="key">
                                <td>{{ value.symbol }} {{ value.amount }}</td>
                                <td>
                                    <InputForm v-model="value.quantity" :name="`d-${value.symbol}-${value.amount}`" type="number" />
                                </td>
                                <td>{{ value.symbol }} {{ value.amount * value.quantity }}</td>
                            </tr>
                            <tr>
                                <td class="text-right font-bold" colspan="2">Total</td>
                                <td class="font-bold">
                                    {{ group[0].symbol }}
                                    {{ group.reduce((sum: any, item: any) => sum + item.amount * item.quantity, 0).toLocaleString() }}
                                </td>
                            </tr>
                        </template>
                    </TheTable>
                </div>
            </div>

            <div class="modal-action mt-6 flex gap-2">
                <Link :href="route('dashboard.cash-count.index')">
                    <Btn text="Cancelar" is-secondary />
                </Link>
                <Btn :loading="form.processing" type="submit" text="Guardar" />
            </div>
        </Form>
    </AppLayout>
</template>
