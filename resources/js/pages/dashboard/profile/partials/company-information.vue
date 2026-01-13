<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import useAuth from '@/composables/useAuth';
import toast, { responseError } from '@/utils/toast';
import { useForm as useInertiaForm } from '@inertiajs/vue3';
import { useForm } from 'vee-validate';
import { watch } from 'vue';

const { user } = useAuth();

defineProps<{
    currencies: string[];
}>();

const form = useInertiaForm({});

const { handleSubmit, isSubmitting, values, setFieldValue } = useForm({
    initialValues: {
        name: user.company?.name ?? '',
        default_currency: user.company?.default_currency ?? '',
        billing_currency: user.company?.billing_currency ?? '',
        exchange_rate: user.company?.exchange_rate ?? '',
        website: user.company?.website ?? '',
        phone: user.company?.phone ?? '',
        address: user.company?.address ?? '',
        email: user.company?.email ?? '',
        tax_id: user.company?.tax_id ?? '',
    },
});

const submit = handleSubmit((values: any) => {
    form.transform(() => ({
        ...values,
    })).put(route('dashboard.empresa.update'), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            toast.success('Actualizado');
        },
        onError: (response) => {
            responseError(response);
        },
    });
});

watch(
    () => values.billing_currency,
    (newValue: string) => {
        if (newValue !== '') {
            setFieldValue('default_currency', newValue);
        }
    },
);
</script>

<template>
    <form @submit="submit" class="flex flex-col rounded-lg bg-white p-6 shadow">
        <div class="mb-4 text-xs font-bold text-gray-400 uppercase">Información de la empresa</div>

        <div class="flex flex-1 flex-col gap-4">
            <InputVee text="Nombre" name="name" placeholder="ej. Mi empresa S.A. de C.V." rules="required" />

            <InputVee text="Sitio web" name="website" placeholder="ej. https://miempresa.com" rules="url" />

            <InputVee text="Teléfono" name="phone" placeholder="ej. +505 1234 5678" />

            <InputVee text="Dirección" name="address" placeholder="ej. Calle 123, Ciudad, País" />

            <InputVee text="Correo electrónico" name="email" placeholder="ej. ejemplo@gmail.com" rules="email" />

            <InputVee text="Documento (Identificación fiscal)" name="tax_id" placeholder="ej. 0612345678901" />

            <InputVee mode="select" text="Moneda de facturación" name="billing_currency">
                <option value="">Ambas</option>
                <option v-for="currency in currencies" :key="currency" :value="currency">
                    {{ currency }}
                </option>
            </InputVee>

            <InputVee mode="select" :disabled="values.billing_currency !== ''" text="Moneda por defecto" name="default_currency" rules="required">
                <option value="">Seleccionar</option>
                <option v-for="currency in currencies" :key="currency" :value="currency">
                    {{ currency }}
                </option>
            </InputVee>

            <InputVee
                v-if="!values.billing_currency"
                text="Precio del dolar (NIO)"
                name="exchange_rate"
                placeholder="ej. 37"
                rules="required|numeric"
            />
        </div>

        <div class="modal-action">
            <Btn :loading="form.processing || isSubmitting" type="submit" text="Actualizar" />
        </div>
    </form>
</template>
