<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import GuestLayout from '@/layouts/GuestLayout.vue';
import { responseError } from '@/utils/toast';
import { Link, useForm as useInertiaForm } from '@inertiajs/vue3';
import { useForm } from 'vee-validate';

const { handleSubmit, isSubmitting } = useForm({
    initialValues: {
        name: '',
        username: '',
        password: '',
        password_confirmation: '',
        company: '',
    },
});

const form = useInertiaForm({});

const submit = handleSubmit((values) => {
    form.transform(() => ({
        ...values,
        username: values.username.trim().toLowerCase(),
    })).post(route('registro.store'), {
        onError: responseError,
    });
});
</script>

<template>
    <GuestLayout title="Registro">
        <form @submit="submit" class="mb-4 flex flex-col gap-4">
            <InputVee text="Nombre completo" name="name" placeholder="ej. Jual Rulfo" rules="required" />

            <InputVee text="Correo" name="username" placeholder="ej. juanrulfo@gmail.com" type="email" rules="required|email" />

            <InputVee text="Contraseña" type="password" name="password" placeholder="********" rules="required|password" />

            <InputVee
                text="Confirmar contraseña"
                type="password"
                name="password_confirmation"
                placeholder="********"
                rules="required|confirmed:@password"
            />

            <InputVee text="Empresa" name="company" placeholder="ej. Mi empresa S.A. de C.V." rules="required" />

            <Btn :loading="form.processing || isSubmitting" text="Crear cuenta" class="my-4 w-full" type="submit" />
        </form>

        <div class="text-center text-gray-400">
            ¿Ya tienes cuenta?
            <Link :href="route('login')" class="text-neutral"> Iniciar sesión </Link>
        </div>
    </GuestLayout>
</template>
