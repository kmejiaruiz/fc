<template>
    <div>
        <Btn text="Agregar" @click.prevent="openModal = true" />

        <Modal :isOpen="openModal" title="Agregar">
            <form @submit.prevent="addItem">
                <div class="flex flex-col gap-4 py-4">
                    <InputVee
                        v-if="IS_MULTI_CURRENCY"
                        mode="select"
                        text="Moneda"
                        name="original_currency"
                        @keydown.enter.prevent="focusOn('description')"
                        @change.prevent="focusOn('description')"
                    >
                        <option value="USD">USD</option>
                        <option value="NIO">NIO</option>
                    </InputVee>

                    <InputVee
                        name="description"
                        text="Descripción"
                        placeholder="ej. Servicio de consultoría"
                        rules="required"
                        @keydown.enter.prevent="focusOn('original_unit_price')"
                    />

                    <InputVee
                        name="original_unit_price"
                        text="Precio unitario"
                        type="number"
                        rules="required|gt:0"
                        placeholder="ej. 100.00"
                        @keydown.enter.prevent="focusOn('quantity')"
                    />

                    <InputVee
                        name="quantity"
                        text="Cantidad"
                        type="number"
                        placeholder="ej. 1"
                        rules="required|min_value:1"
                        @keydown.enter.prevent="addItem"
                    />
                </div>

                <div class="modal-action">
                    <Btn text="Cancelar" is-secondary @click.prevent="closeModal" />
                    <Btn type="submit" text="Agregar" />
                </div>
            </form>
        </Modal>
    </div>
</template>

<script setup lang="ts">
import Modal from '@/components/Modal.vue';
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import useAuth from '@/composables/useAuth';
import { IInvoiceItem } from '@/types';
import { useForm } from 'vee-validate';
import { ref, watch } from 'vue';

const openModal = ref(false);
const { DEFAULT_CURRENCY, IS_MULTI_CURRENCY } = useAuth();
const emit = defineEmits(['addItem']);
const calculateOriginalTotal = (item: IInvoiceItem): number => item.quantity * item.original_unit_price;

const { handleSubmit, resetForm } = useForm<IInvoiceItem>({
    initialValues: {
        description: '',
        quantity: 1,
        original_currency: DEFAULT_CURRENCY,
        original_unit_price: 0,
    },
});

const addItem = handleSubmit((values: IInvoiceItem) => {
    emit('addItem', {
        ...values,
        original_total_price: calculateOriginalTotal(values),
    });

    closeModal();
});

function closeModal() {
    resetForm();
    openModal.value = false;
}

watch(
    () => openModal.value,
    async (newVal) => {
        if (newVal) {
            resetForm();
            setTimeout(() => {
                document.getElementById('description')?.focus();
            }, 100);
        }
    },
);

function focusOn(fieldName: string) {
    document.getElementById(fieldName)?.focus();
}
</script>
