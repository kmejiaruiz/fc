<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputFilter from '@/components/form/InputFilter.vue';
import InputVee from '@/components/form/InputVee.vue';
import Modal from '@/components/Modal.vue';
import Paginator from '@/components/paginator.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { IBankAccount, Paginated } from '@/types';
import { clean } from '@/utils/query-params';
import toast, { responseError } from '@/utils/toast';
import { router, useForm as useInertiaForm } from '@inertiajs/vue3';
import { IconEdit, IconTrash } from '@tabler/icons-vue';
import { watchDebounced } from '@vueuse/core';
import { useForm } from 'vee-validate';
import { ref } from 'vue';

interface Props {
    accounts: Paginated<IBankAccount>;
}

defineProps<Props>();

const openModal = ref(false);

const form = useInertiaForm({});

const { handleSubmit, resetForm, setValues, isSubmitting, values } = useForm({
    initialValues: {
        id: 0,
        bank_name: '',
        number: '',
        holder: '',
        currency: '',
        status: 'ACTIVO',
    },
});

const urlSearchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    bank_name: urlSearchParams.get('bank_name') || '',
    currency: urlSearchParams.get('currency') || '',
    status: urlSearchParams.get('status') || '',
});

watchDebounced(
    () => queryParams.value,
    (newParams) => {
        router.get(
            route('dashboard.cuentas-bancarias.index'),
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
        form.put(route('dashboard.cuentas-bancarias.update', values.id), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                toast.success('Actualizado');
                closeModal();
            },
        });
    } else {
        form.post(route('dashboard.cuentas-bancarias.store'), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                toast.success('Creado');
                closeModal();
            },
        });
    }
});

function edit(account: IBankAccount) {
    setValues(account);
    openModal.value = true;
}

function closeModal() {
    openModal.value = false;
    resetForm();
}

function destroy(id: number) {
    if (!confirm('¿Estás seguro de eliminar esta cuenta bancaria?')) return;

    router.delete(route('dashboard.cuentas-bancarias.destroy', id), {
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
    <AppLayout title="Cuentas Bancarias">
        <template #action>
            <Btn text="Crear" @click.prevent="openModal = true" />
        </template>

        <Modal :isOpen="openModal" title="Cuenta Bancaria">
            <form @submit="onSubmit">
                <div class="flex flex-col gap-4 py-4">
                    <InputVee name="bank_name" text="Banco" placeholder="ej. Banco Nacional" rules="required" />

                    <InputVee name="number" text="Número de cuenta" placeholder="ej. 12345678" rules="required" />

                    <InputVee name="holder" text="Titular" rules="required" placeholder="ej. Juan Pérez" />

                    <InputVee mode="select" text="Moneda" name="currency">
                        <option value="">Seleccionar</option>
                        <option value="USD">USD</option>
                        <option value="NIO">NIO</option>
                    </InputVee>

                    <InputVee mode="select" text="Estado" name="status">
                        <option value="ACTIVO">ACTIVO</option>
                        <option value="INACTIVO">INACTIVO</option>
                    </InputVee>
                </div>

                <div class="modal-action">
                    <Btn text="Cancelar" is-secondary @click.prevent="closeModal" />
                    <Btn :loading="isSubmitting || form.processing" type="submit" :text="values.id ? 'Actualizar' : 'Crear'" />
                </div>
            </form>
        </Modal>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <InputFilter v-model="queryParams.bank_name" name="bank_name" text="Banco" placeholder="ej. Banco Nacional" />

            <InputFilter mode="select" text="Moneda" name="currency" v-model="queryParams.currency">
                <option value="">Todas</option>
                <option v-for="item in ['USD', 'NIO']" :key="item" :value="item">
                    {{ item }}
                </option>
            </InputFilter>

            <InputFilter mode="select" text="Estado" name="status" v-model="queryParams.status">
                <option value="">Todos</option>
                <option value="ACTIVO">ACTIVO</option>
                <option value="INACTIVO">INACTIVO</option>
            </InputFilter>
        </div>

        <TheTable>
            <template #header>
                <th>#</th>
                <th>Banco</th>
                <th>Cuenta</th>
                <th>Titular</th>
                <th>Moneda</th>
                <th>Estado</th>
                <td>Acciones</td>
            </template>
            <template #body>
                <tr v-if="!accounts.data.length">
                    <td colspan="7" class="text-center text-gray-400">No hay datos que mostrar</td>
                </tr>
                <tr v-for="(item, index) in accounts.data" :key="item.id">
                    <td>
                        {{ (accounts.from || 0) + index }}
                    </td>
                    <td>
                        {{ item.bank_name }}
                    </td>
                    <td>
                        {{ item.number }}
                    </td>
                    <td>
                        {{ item.holder }}
                    </td>
                    <td>
                        {{ item.currency }}
                    </td>
                    <td>
                        {{ item.status }}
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

        <Paginator
            :current="accounts.current_page"
            :prev="accounts.prev_page_url"
            :next="accounts.next_page_url"
            :pages="accounts.links?.length - 2"
        />
    </AppLayout>
</template>
