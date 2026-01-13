<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import type { IEntity } from '@/types';
import toast, { responseError } from '@/utils/toast';
import { Link, useForm as useInertiaForm } from '@inertiajs/vue3';
import { useForm } from 'vee-validate';

const props = defineProps<{ entity?: IEntity; roles: string[] }>();

const { handleSubmit, isSubmitting } = useForm({
    initialValues: {
        id: props.entity?.id || null,
        type: props.entity?.type || 'PERSONA',
        name: props.entity?.name || '',
        identification_type: props.entity?.identification_type || '',
        identification_number: props.entity?.identification_number || '',
        email: props.entity?.email || '',
        phone: props.entity?.phone || '',
        address: props.entity?.address || '',
    },
});

const form = useInertiaForm({
    roles: props.entity?.roles?.map((role: any) => role.name) || ['CLIENTE'],
});

const submit = handleSubmit((values: any) => {
    if (values.identification_type && !values.identification_number) {
        toast.error('El número de identificación es requerido cuando se selecciona un tipo de identificación.');
        return;
    }

    if (form.roles.length === 0) {
        toast.error('Seleccione al menos un rol para la entidad.');
        return;
    }

    form.transform((data) => ({
        ...values,
        ...data,
        identification_number: values.identification_type ? values.identification_number : '',
    }));

    if (values.id) {
        form.put(route('dashboard.entidades.update', values.id), {
            onSuccess: () => {
                toast.success('Actualizado');
            },
            onError: responseError,
        });
    } else {
        form.post(route('dashboard.entidades.store'), {
            onSuccess: () => {
                toast.success('Creado');
            },
            onError: responseError,
        });
    }
});
</script>

<template>
    <AppLayout :title="entity ? 'Actualizar' : 'Crear'">
        <form @submit="submit">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div class="flex flex-col gap-4 rounded-lg bg-white p-6 shadow">
                    <div class="text-xs font-bold text-gray-400 uppercase">Información general</div>

                    <InputVee name="name" text="Nombre" rules="required" placeholder="ej. Mi empresa S.A" />

                    <InputVee mode="select" text="Tipo de entidad" name="type" rules="required">
                        <option value="">Seleccionar</option>
                        <option value="PERSONA">Persona</option>
                        <option value="EMPRESA">Empresa</option>
                    </InputVee>

                    <InputVee mode="select" text="Tipo de identificación" name="identification_type">
                        <option value="">Seleccionar</option>
                        <option value="CEDULA">CÉDULA</option>
                        <option value="RUC">RUC</option>
                    </InputVee>

                    <InputVee name="identification_number" text="Número de identificación" placeholder="ej. 12345678" />
                </div>

                <div class="flex flex-col gap-4 rounded-lg bg-white p-6 shadow">
                    <div class="text-xs font-bold text-gray-400 uppercase">Contacto (opcional)</div>
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <InputVee name="email" text="Correo" rules="email" placeholder="ej. example@gmail.com" />

                        <InputVee name="phone" text="Teléfono" type="tel" placeholder="ej. 88888888" />
                    </div>

                    <InputVee name="address" text="Dirección" placeholder="ej. Calle 123" />

                    <div class="text-xs font-bold text-gray-400 uppercase">Roles de la entidad</div>

                    <div class="flex flex-col gap-4">
                        <label
                            v-for="(item, index) in roles"
                            :key="index"
                            :for="`role_${index}`"
                            class="flex w-fit cursor-pointer items-center gap-2 text-sm"
                        >
                            <input :id="`role_${index}`" type="checkbox" v-model="form.roles" :value="item" class="checkbox checkbox-neutral" />
                            {{ item }}
                        </label>
                    </div>
                </div>
            </div>

            <div class="modal-action">
                <Link :href="route('dashboard.entidades.index')">
                    <Btn text="Cancelar" is-secondary />
                </Link>
                <Btn :loading="form.processing || isSubmitting" type="submit" :text="entity ? 'Actualizar' : 'Crear'" />
            </div>
        </form>
    </AppLayout>
</template>
