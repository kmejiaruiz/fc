<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import GuestLayout from '@/layouts/GuestLayout.vue';
import { responseError } from '@/utils/toast';
import { Link, useForm as useInertiaForm } from '@inertiajs/vue3';
import { Field, useForm } from 'vee-validate';

const { handleSubmit, isSubmitting } = useForm({
    initialValues: {
        username: '',
        password: '',
        remember: false,
    },
});

const form = useInertiaForm({});

const submit = handleSubmit((values: any) => {
    form.transform(() => ({
        ...values,
        username: values.username.trim().toLowerCase(),
    })).post(route('login.store'), {
        onError: responseError,
    });
});
</script>

<template>
    <GuestLayout title="Iniciar sesión">
        <form @submit="submit" class="mb-4 flex flex-col gap-4">
            <InputVee text="Usuario" name="username" autofocus type="email" placeholder="ej. ejemplo@gmail.com" rules="required|email" />

            <InputVee text="Contraseña" name="password" type="password" placeholder="********" rules="required" />

            <label for="remember" class="flex w-fit cursor-pointer items-center gap-2 text-sm">
                <Field id="remember" type="checkbox" name="remember" class="checkbox checkbox-neutral" :value="true" :unchecked-value="false" />
                Recordarme
            </label>

            <Btn :loading="form.processing || isSubmitting" text="Entrar" class="my-4 w-full" type="submit" />
        </form>

        <div class="flex items-center justify-center gap-2">
            <span class="text-gray-400"> ¿No tienes cuenta? </span>
            <Link :href="route('registro.index')"> Regístrate </Link>
        </div>
    </GuestLayout>
</template>
