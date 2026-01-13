<script setup lang="ts">
import Paginator from '@/components/paginator.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { format } from '@formkit/tempo';
import { Link } from '@inertiajs/vue3';
import { IconCircleCheck, IconEye, IconX } from '@tabler/icons-vue';

interface Props {
    user: any;
    payments: any;
    assigned_loans: any;
}

const props = defineProps<Props>();

const routes = [{ to: route('dashboard.users.index'), name: 'Usuarios' }, { name: props.user.name }];
</script>

<template>
    <AppLayout title="Prestamos" :routes="routes">
        <TheTable class="mb-6">
            <template #header>
                <th></th>
                <th>Cliente</th>
                <th>ID</th>
                <th>Estado</th>
                <th>Período</th>
                <th>Monto</th>
                <th>Interés</th>
                <th>Total a pagar</th>
                <th>Abono</th>
                <th>Frecuencia</th>
                <td>Acciones</td>
            </template>
            <template #body>
                <tr v-if="!assigned_loans.data.length">
                    <td colspan="11" class="text-center text-gray-400">No hay datos que mostrar</td>
                </tr>
                <tr v-for="loan in assigned_loans.data" :key="loan.id">
                    <td>
                        <IconCircleCheck v-if="loan.authorized_by" class="text-green-600" />
                        <IconX v-else class="text-gray-300" />
                    </td>
                    <td>
                        {{ loan.client.name }}
                    </td>
                    <td>{{ loan.code }}</td>
                    <td nowrap>
                        <span class="badge badge-ghost">{{ loan.status }}</span>
                    </td>
                    <td>{{ format(loan.start_date, 'short') }} - {{ format(loan.end_date, 'short') }}</td>
                    <td>{{ loan.formatted.amount }}</td>
                    <td>{{ loan.formatted.interest_amount }} ({{ loan.interest_percentage }}%)</td>
                    <td>{{ loan.formatted.total_amount }}</td>
                    <td>{{ loan.formatted.payment_amount }}</td>
                    <td>{{ loan.frequency }}</td>
                    <td>
                        <Link :href="route('dashboard.clients.loans.show', [loan.client_id, loan.id])">
                            <IconEye />
                        </Link>
                    </td>
                </tr>
            </template>
        </TheTable>

        <Paginator
            :current="assigned_loans.current_page"
            :prev="assigned_loans.prev_page_url"
            :next="assigned_loans.next_page_url"
            :pages="assigned_loans.links.length - 2"
        />

        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 class="text-lg font-bold">Pagos</h2>
        </div>

        <TheTable>
            <template #header>
                <th>Cliente</th>
                <th>Fecha del abono</th>
                <th>Monto a abonar</th>
                <th>Abonado</th>
                <th>Pagado el</th>
            </template>
            <template #body>
                <tr v-if="!payments.data.length">
                    <td colspan="4" class="text-center text-gray-400">No hay datos que mostrar</td>
                </tr>
                <tr v-for="payment in payments.data" :key="payment.id" :id="`payment-table-row-${payment.id}`">
                    <td>
                        {{ payment.client.name }}
                    </td>
                    <td>
                        {{ format(payment.date_to_pay) }}
                    </td>
                    <td>
                        {{ payment.formatted.amount_to_pay }}
                    </td>
                    <td>
                        {{ payment.formatted.amount_paid }}
                    </td>
                    <td>
                        <span v-if="payment.paid_at">
                            {{ format(payment.paid_at, { date: 'long', time: 'short' }) }}
                        </span>
                    </td>
                </tr>
            </template>
        </TheTable>

        <Paginator
            :current="payments.current_page"
            :prev="payments.prev_page_url"
            :next="payments.next_page_url"
            :pages="payments.links.length - 2"
        />
    </AppLayout>
</template>
