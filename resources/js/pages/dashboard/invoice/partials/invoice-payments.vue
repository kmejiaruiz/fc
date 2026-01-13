<template>
    <div class="mb-6">
        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 class="text-lg font-bold">Pagos</h2>
            <Btn v-if="invoice.is_valid" text="Nuevo" @click.prevent="openModal = true" />
        </div>

        <Modal :isOpen="openModal" title="Pago">
            <form @submit="onSubmit">
                <div class="flex flex-col gap-4 py-4">
                    <div v-if="values.original_currency !== invoice.currency" role="alert" class="alert alert-neutral alert-soft">
                        <div>
                            <span>
                                El pago ({{ values.original_currency }}) se convertirá a la moneda de la factura ({{ invoice.currency }}) usando el
                                tipo de cambio configurado
                            </span>
                            <InputVee
                                v-if="!invoice.exchange_rate"
                                name="exchange_rate"
                                text="Precio del dólar (NIO)"
                                rules="required"
                                placeholder="ej. 37"
                                type="number"
                                class="text-neutral"
                            />
                        </div>
                    </div>

                    <InputVee v-if="IS_MULTI_CURRENCY" mode="select" text="Moneda" name="original_currency" rules="required">
                        <option value="">Seleccionar</option>
                        <option v-for="currency in currencies" :key="currency" :value="currency">
                            {{ currency }}
                        </option>
                    </InputVee>

                    <InputVee name="original_amount" text="Monto" placeholder="ej. 100.00" rules="required|gt:0" type="number" />

                    <InputVee mode="select" text="Método de pago" name="method" rules="required">
                        <option value="">Seleccionar</option>
                        <option v-for="method in methods" :key="method" :value="method">
                            {{ method }}
                        </option>
                    </InputVee>

                    <template v-if="methods_requiring_account.includes(values.method)">
                        <InputVee mode="select" text="Cuenta Bancaria" name="bank_account_id" rules="required">
                            <option value="">Seleccionar</option>
                            <option v-for="account in accounts" :key="account.id" :value="account.id">
                                {{ account.bank_name }} {{ account.number }} ({{ account.currency }})
                            </option>
                        </InputVee>

                        <InputVee name="reference" text="Referencia" placeholder="ej. 12345678" rules="required" />
                    </template>
                </div>

                <div class="modal-action">
                    <Btn text="Cancelar" is-secondary @click.prevent="closeModal" />
                    <Btn :loading="isSubmitting || form.processing" type="submit" text="Guardar" />
                </div>
            </form>
        </Modal>

        <TheTable>
            <template #header>
                <th>#</th>
                <th>Fecha</th>
                <th>Código</th>
                <th>Método</th>
                <th>Monto</th>
                <th>Saldo</th>
                <th>Acciones</th>
            </template>
            <template #body>
                <tr v-if="!invoice.payments?.length">
                    <td colspan="7" class="text-center text-gray-400">No hay datos que mostrar</td>
                </tr>
                <tr v-for="(item, index) in invoice.payments" :key="item.id" :class="{ 'line-through opacity-50': !item.is_valid }">
                    <td>
                        {{ index + 1 }}
                    </td>
                    <td>
                        {{ formatDate(item.created_at) }}
                    </td>
                    <td>
                        {{ item.code }}
                    </td>
                    <td>
                        {{ item.method }}
                    </td>
                    <td>
                        {{ formatMoney(item.original_amount, item.original_currency) }}
                    </td>
                    <td>
                        {{ formatMoney(item.balance, invoice.currency) }}
                    </td>
                    <td>
                        <Link :href="route('dashboard.facturas.pagos.show', [invoice.id, item.id])">
                            <IconEye />
                        </Link>
                    </td>
                </tr>
            </template>
        </TheTable>
    </div>
</template>

<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import Modal from '@/components/Modal.vue';
import TheTable from '@/components/TheTable.vue';
import useAuth from '@/composables/useAuth';
import { IBankAccount, IInvoice } from '@/types';
import { convertAmount } from '@/utils/currency';
import { formatDate, formatMoney } from '@/utils/format';
import toast, { responseError } from '@/utils/toast';
import { Link, useForm as useInertiaForm } from '@inertiajs/vue3';
import { IconEye } from '@tabler/icons-vue';
import { useForm } from 'vee-validate';
import { ref } from 'vue';

const { invoice, methods_requiring_account, methods } = defineProps<{
    invoice: IInvoice;
    methods: string[];
    methods_requiring_account: string[];
    accounts: IBankAccount[];
    currencies: string[];
}>();

const openModal = ref(false);
const form = useInertiaForm({});
const { DEFAULT_CURRENCY, IS_MULTI_CURRENCY, EXCHANGE_RATE } = useAuth();

const { handleSubmit, resetForm, isSubmitting, values } = useForm({
    initialValues: {
        original_currency: DEFAULT_CURRENCY,
        exchange_rate: invoice.exchange_rate || EXCHANGE_RATE,
        original_amount: 0,
        currency: invoice.currency,
        amount: 0,
        method: methods[0] || '',
        reference: '',
        bank_account_id: null,
        invoice_id: invoice.id,
    },
});

const onSubmit = handleSubmit(async (values) => {
    const exchange_rate = Number(invoice.exchange_rate || values.exchange_rate || null);

    if (values.original_currency !== invoice.currency) {
        values.amount = convertAmount(values.original_amount, values.original_currency, invoice.currency, exchange_rate);
    } else {
        values.amount = values.original_amount;
    }

    if (!methods_requiring_account.includes(values.method)) {
        values.bank_account_id = null;
        values.reference = '';
    }

    form.transform(() => ({
        ...values,
        exchange_rate: exchange_rate,
    })).post(route('dashboard.pagos.store'), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            toast.success('Pago registrado');
            closeModal();
        },
        onError: responseError,
    });
});

function closeModal() {
    openModal.value = false;
    resetForm();
}
</script>
