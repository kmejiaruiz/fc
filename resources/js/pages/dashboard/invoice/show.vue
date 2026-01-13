<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { IBankAccount, IInvoice } from '@/types';
import { formatDate, formatMoney } from '@/utils/format';
import InvoiceDetails from './partials/invoice-details.vue';
import InvoicePayments from './partials/invoice-payments.vue';

const { invoice, methods_requiring_account, methods } = defineProps<{
    invoice: IInvoice;
    balance: number;
    methods: string[];
    methods_requiring_account: string[];
    accounts: IBankAccount[];
    currencies: string[];
}>();
</script>

<template>
    <AppLayout title="Factura">
        <template #action>
            <Btn text="Imprimir" />
        </template>

        <div v-if="!invoice.is_valid" role="alert" class="alert alert-error mb-4">
            <div class="flex flex-col gap-2">
                <div>
                    Esta factura fue anulada <span v-if="invoice.canceled_at">el {{ formatDate(invoice.canceled_at) }}</span> por
                    {{ invoice.canceller?.name }}
                </div>
                <div>
                    Motivo:
                    {{ invoice.cancellation_reason }}
                </div>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div>
                <InvoiceDetails :invoice="invoice" :balance="balance" />
            </div>
            <div>
                <TheTable>
                    <template #header>
                        <th>Desc</th>
                        <th>Precio</th>
                        <th>Cant.</th>
                        <th>Total</th>
                    </template>
                    <template #body>
                        <tr v-if="!invoice.items.length">
                            <td colspan="6" class="text-center text-gray-400">No hay datos que mostrar</td>
                        </tr>
                        <tr v-for="(item, index) in invoice.items" :key="index">
                            <td>
                                <div class="flex flex-col gap-2">
                                    <span>
                                        {{ item.description }}
                                    </span>
                                    <span v-if="item.external_id" class="text-sm text-gray-400">
                                        {{ item.external_id }}
                                    </span>
                                </div>
                            </td>
                            <td>{{ formatMoney(item.original_unit_price, item.original_currency) }}</td>
                            <td>{{ item.quantity }}</td>
                            <td>{{ formatMoney(item.original_unit_price, item.original_currency) }}</td>
                        </tr>
                    </template>
                </TheTable>
            </div>
        </div>

        <InvoicePayments
            :invoice="invoice"
            :methods="methods"
            :methods_requiring_account="methods_requiring_account"
            :accounts="accounts"
            :currencies="currencies"
        />
    </AppLayout>
</template>
