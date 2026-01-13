<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import GuestLayout from '@/layouts/GuestLayout.vue';
import toast from '@/utils/toast';
import { useForm } from '@inertiajs/vue3';
import { Form } from 'vee-validate';

interface Props {
    resetPasswordUrl: string;
}

const { resetPasswordUrl } = defineProps<Props>();

const form = useForm({
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(resetPasswordUrl, {
        onSuccess: () => {
            toast.success('Contraseña restablecida');
        },
    });
};
</script>

<template>
    <GuestLayout title="Restablecer contraseña">
        <Form @submit="submit" class="mb-4 flex flex-col gap-4">
            <h2 class="text-gray-400">Usuario: {{ route().params.username }}</h2>

            <InputForm
                text="Nueva contraseña"
                v-model="form.password"
                type="password"
                name="contraseña"
                placeholder="Escribe tu contraseña"
                rules="required|password"
            />

            <InputForm
                text="Confirmar contraseña"
                v-model="form.password_confirmation"
                type="password"
                name="confirmar"
                placeholder="Confirma tu contraseña"
                rules="required|confirmed:@contraseña"
            />

            <Btn :loading="form.processing" text="Restablecer" class="mt-4 w-full" type="submit" />
        </Form>
    </GuestLayout>
</template>
