<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import useAuth from '@/composables/useAuth';
import toast, { responseError } from '@/utils/toast';
import { useForm as useInertiaForm } from '@inertiajs/vue3';
import { useForm } from 'vee-validate';

const { user } = useAuth();

const { handleSubmit, isSubmitting } = useForm({
    initialValues: {
        name: user.name ?? '',
        username: user.username ?? '',
    },
});

const form = useInertiaForm({});

const submit = handleSubmit((values: any) => {
    form.transform(() => ({
        ...values,
    })).put(route('dashboard.profile.update'), {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            toast.success('Actualizado');
        },
        onError: responseError,
    });
});
</script>

<template>
    <form @submit="submit" class="flex flex-col rounded-lg bg-white p-6 shadow">
        <div class="mb-4 text-xs font-bold text-gray-400 uppercase">Información de la cuenta</div>

        <div class="flex flex-1 flex-col gap-4">
            <InputVee text="Nombre completo" name="name" placeholder="ej. Juan Rulfo" rules="required" />

            <InputVee text="Usuario" name="username" placeholder="ej. juan@gmail.com" rules="required|email" />
        </div>

        <div class="modal-action">
            <Btn :loading="form.processing || isSubmitting" type="submit" text="Actualizar" />
        </div>
    </form>
</template>
