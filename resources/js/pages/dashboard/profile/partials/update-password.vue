<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import toast, { responseError } from '@/utils/toast';
import { useForm as useInertiaForm } from '@inertiajs/vue3';
import { useForm } from 'vee-validate';

const { handleSubmit, isSubmitting, resetForm } = useForm({
    initialValues: {
        current_password: '',
        password: '',
        password_confirmation: '',
    },
});

const form = useInertiaForm({});

const submit = handleSubmit((values: any) => {
    form.transform(() => ({
        ...values,
    })).put(route('password.update'), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            resetForm();
            toast.success('Actualizado');
        },
        onError: responseError,
    });
});
</script>

<template>
    <form @submit="submit" class="flex flex-col rounded-lg bg-white p-6 shadow">
        <div class="mb-4 text-xs font-bold text-gray-400 uppercase">Seguridad de la cuenta</div>
        <div class="flex flex-1 flex-col gap-4">
            <InputVee text="Contraseña actual" name="current_password" placeholder="********" rules="required" type="password" />

            <InputVee text="Nueva contraseña" name="password" placeholder="********" rules="required|password" type="password" />

            <InputVee
                text="Confirmar nueva contraseña"
                name="password_confirmation"
                placeholder="********"
                rules="required|confirmed:@password"
                type="password"
            />
        </div>

        <div class="modal-action">
            <Btn :loading="form.processing || isSubmitting" type="submit" text="Actualizar" />
        </div>
    </form>
</template>
