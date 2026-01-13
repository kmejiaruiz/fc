<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import Modal from '@/components/Modal.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { IInvoice, IPayment } from '@/types';
import { formatDate, formatMoney } from '@/utils/format';
import toast, { responseError } from '@/utils/toast';
import { useForm as useInertiaForm } from '@inertiajs/vue3';
import { useForm } from 'vee-validate';
import { ref } from 'vue';

const props = defineProps<{
    invoice: IInvoice;
    payment: IPayment;
}>();

const openModal = ref(false);
const form = useInertiaForm({});

const { handleSubmit, resetForm, isSubmitting } = useForm({
    initialValues: {
        cancellation_reason: '',
    },
});

const onSubmit = handleSubmit((values) => {
    form.transform(() => ({
        ...values,
    })).put(route('dashboard.facturas.pagos.update', [props.invoice.id, props.payment.id]), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            toast.success('Pago anulado');
            closeModal();
        },
        onError: responseError,
    });
});

function closeModal() {
    resetForm();
    openModal.value = false;
}
</script>

<template>
    <AppLayout title="Pago">
        <template #action>
            <Btn text="Imprimir" />
        </template>

        <div v-if="!payment.is_valid" role="alert" class="alert alert-error mb-4">
            <div class="flex flex-col gap-2">
                <div>
                    Este pago fue anulado <span v-if="payment.canceled_at">el {{ formatDate(payment.canceled_at) }}</span> por
                    {{ payment.canceller?.name }}
                </div>
                <div>
                    Motivo:
                    {{ payment.cancellation_reason }}
                </div>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div>
                <TheTable isFixed>
                    <template #body>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">ID</td>
                            <td>{{ payment.id }}</td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Creado</td>
                            <td>{{ formatDate(payment.created_at) }}</td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Fecha</td>
                            <td>{{ payment.date }}</td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Usuario</td>
                            <td>{{ payment.user?.name }}</td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Serie</td>
                            <td>{{ payment.serie }}</td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Codigo</td>
                            <td>{{ payment.code }}</td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Metodo de pago</td>
                            <td>{{ payment.method }}</td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Cuenta bancaria</td>
                            <td>
                                <span v-if="payment.bank_account">
                                    {{ payment.bank_account.bank_name }} -
                                    {{ payment.bank_account.number }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Referencia</td>
                            <td>
                                {{ payment.reference }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Monto</td>
                            <td>
                                {{ formatMoney(payment.original_amount, payment.original_currency) }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Saldo</td>
                            <td>
                                {{ formatMoney(payment.balance, invoice.currency) }}
                            </td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Estado</td>
                            <td>
                                <span class="badge badge-neutral">
                                    {{ payment.status }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="border-r border-gray-200 text-gray-400">Acciones</td>
                            <td>
                                <button v-if="payment.is_valid" class="text-error cursor-pointer" type="button" @click.prevent="openModal = true">
                                    Anular pago
                                </button>
                            </td>
                        </tr>
                    </template>
                </TheTable>
            </div>
        </div>

        <Modal :isOpen="openModal" title="Anular Pago">
            <form @submit="onSubmit">
                <div class="flex flex-col gap-4 py-4">
                    <InputVee name="cancellation_reason" text="Motivo de anulación" placeholder="ej. Pago duplicado" rules="required" />
                </div>

                <div class="modal-action">
                    <Btn text="Cancelar" is-secondary @click.prevent="closeModal" />
                    <Btn :loading="isSubmitting || form.processing" type="submit" text="Anular" />
                </div>
            </form>
        </Modal>
    </AppLayout>
</template>
