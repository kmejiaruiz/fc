<template>
    <TheTable isFixed>
        <template #body>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">ID</td>
                <td>{{ invoice.id }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Cajero</td>
                <td class="uppercase">{{ invoice.user?.name }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Entidad</td>
                <td>
                    <a v-if="invoice.entity" class="link" :href="route('dashboard.entidades.show', invoice.entity.id)"> {{ invoice.entity.name }} </a>
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Fecha</td>
                <td>{{ invoice.date }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Tipo</td>
                <td>
                    <span class="badge badge-neutral">{{ invoice.type }}</span>
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Serie</td>
                <td>{{ invoice.serie }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Recibo No.</td>
                <td>{{ invoice.code }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Notas</td>
                <td>{{ invoice.notes }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Subtotal</td>
                <td>{{ formatMoney(invoice.subtotal, invoice.currency) }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Descuento</td>
                <td>{{ formatMoney(invoice.discount, invoice.currency) }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Total</td>
                <td>{{ formatMoney(invoice.total, invoice.currency) }}</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Saldo</td>
                <td>
                    {{ formatMoney(balance, invoice.currency) }}
                </td>
            </tr>
            <tr v-if="invoice.exchange_rate">
                <td class="border-r border-gray-200 text-gray-400">Precio del dólar (NIO)</td>
                <td>
                    {{ formatMoney(invoice.exchange_rate, 'NIO') }}
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Estado</td>
                <td>
                    <span class="badge badge-neutral">{{ invoice.status }}</span>
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Acciones</td>
                <td>
                    <div v-if="invoice.is_valid">
                        <button
                            v-if="!invoice.payments?.filter((p) => p.is_valid).length"
                            class="text-error cursor-pointer"
                            type="button"
                            @click.prevent="openModal = true"
                        >
                            Anular factura
                        </button>
                    </div>
                </td>
            </tr>
        </template>
    </TheTable>

    <Modal :isOpen="openModal" title="Anular Factura">
        <form @submit="onSubmit">
            <div class="flex flex-col gap-4 py-4">
                <InputVee name="cancellation_reason" text="Motivo de anulación" placeholder="ej. El cliente solicitó anulación" rules="required" />
            </div>

            <div class="modal-action">
                <Btn text="Cancelar" is-secondary @click.prevent="closeModal" />
                <Btn :loading="isSubmitting || form.processing" type="submit" text="Anular" />
            </div>
        </form>
    </Modal>
</template>

<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import Modal from '@/components/Modal.vue';
import TheTable from '@/components/TheTable.vue';
import { IInvoice } from '@/types';
import { formatMoney } from '@/utils/format';
import toast, { responseError } from '@/utils/toast';
import { useForm as useInertiaForm } from '@inertiajs/vue3';
import { useForm } from 'vee-validate';
import { ref } from 'vue';

const props = defineProps<{
    invoice: IInvoice;
    balance: number;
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
    })).put(route('dashboard.facturas.update', props.invoice.id), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            toast.success('Factura anulada');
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
