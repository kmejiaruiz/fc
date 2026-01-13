<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputFilter from '@/components/form/InputFilter.vue';
import InputVee from '@/components/form/InputVee.vue';
import Modal from '@/components/Modal.vue';
import Paginator from '@/components/paginator.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { ISerie, Paginated } from '@/types';
import { clean } from '@/utils/query-params';
import toast, { responseError } from '@/utils/toast';
import { router, useForm as useInertiaForm } from '@inertiajs/vue3';
import { IconEdit, IconTrash } from '@tabler/icons-vue';
import { watchDebounced } from '@vueuse/core';
import { useForm } from 'vee-validate';
import { ref } from 'vue';

interface Props {
    series: Paginated<ISerie>;
}

defineProps<Props>();

const openModal = ref(false);

const form = useInertiaForm({});

const { handleSubmit, resetForm, setValues, isSubmitting, values } = useForm({
    initialValues: {
        id: 0,
        name: '',
        prefix: '',
    },
});

const urlSearchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    name: urlSearchParams.get('name') || '',
    prefix: urlSearchParams.get('prefix') || '',
});

watchDebounced(
    () => queryParams.value,
    (newParams) => {
        router.get(
            route('dashboard.series.index'),
            {
                ...clean(newParams),
            },
            {
                preserveState: true,
                preserveScroll: true,
            },
        );
    },
    {
        debounce: 500,
        deep: true,
    },
);

const onSubmit = handleSubmit((values: any) => {
    form.transform(() => ({
        ...values,
    }));

    if (values.id) {
        form.put(route('dashboard.series.update', values.id), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                toast.success('Actualizado');
                closeModal();
            },
            onError: responseError,
        });
    } else {
        form.post(route('dashboard.series.store'), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                toast.success('Creado');
                closeModal();
            },
            onError: responseError,
        });
    }
});

function edit(item: ISerie) {
    setValues(item);
    openModal.value = true;
}

function closeModal() {
    openModal.value = false;
    resetForm();
}

function destroy(id: number) {
    if (!confirm('¿Estás seguro de eliminar este registro?')) return;

    router.delete(route('dashboard.series.destroy', id), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            toast.success('Eliminado');
        },
        onError: responseError,
    });
}
</script>

<template>
    <AppLayout title="Series">
        <template #action>
            <Btn text="Crear" @click.prevent="openModal = true" />
        </template>

        <Modal :isOpen="openModal" title="Serie">
            <form @submit="onSubmit">
                <div class="flex flex-col gap-4 py-4">
                    <InputVee name="prefix" text="Prefijo" placeholder="ej. A" rules="required" />

                    <InputVee name="name" text="Nombre" placeholder="ej. Sucursal 1" rules="required" />
                </div>

                <div class="text-xs text-gray-400">
                    El prefijo se utilizará para generar los números de factura, si el prefijo es <strong>A</strong> y el número de factura es
                    <strong>001</strong>, la factura se mostrará como
                    <strong>F-A-0001.</strong>
                    Asegúrate de que el prefijo sea único para cada serie.
                </div>

                <div class="modal-action">
                    <Btn text="Cancelar" is-secondary @click.prevent="closeModal" />
                    <Btn :loading="isSubmitting || form.processing" type="submit" :text="values.id ? 'Actualizar' : 'Crear'" />
                </div>
            </form>
        </Modal>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <InputFilter v-model="queryParams.name" name="name" text="Nombre" placeholder="ej. Sucursal 1" />
            <InputFilter v-model="queryParams.prefix" name="prefix" text="Prefijo" placeholder="ej. A" />
        </div>

        <TheTable>
            <template #header>
                <th>#</th>
                <th>Prefijo</th>
                <th>Nombre</th>
                <td>Acciones</td>
            </template>
            <template #body>
                <tr v-if="!series.data.length">
                    <td colspan="7" class="text-center text-gray-400">No hay datos que mostrar</td>
                </tr>
                <tr v-for="(item, index) in series.data" :key="item.id">
                    <td>
                        {{ (series.from || 0) + index }}
                    </td>
                    <td>
                        {{ item.prefix }}
                    </td>
                    <td>
                        {{ item.name }}
                    </td>
                    <td>
                        <div class="flex items-center gap-4">
                            <button type="button" class="cursor-pointer" @click.prevent="edit(item)">
                                <IconEdit />
                            </button>

                            <button type="button" class="cursor-pointer" @click.prevent="destroy(item.id)">
                                <IconTrash />
                            </button>
                        </div>
                    </td>
                </tr>
            </template>
        </TheTable>

        <Paginator :current="series.current_page" :prev="series.prev_page_url" :next="series.next_page_url" :pages="series.links?.length - 2" />
    </AppLayout>
</template>
