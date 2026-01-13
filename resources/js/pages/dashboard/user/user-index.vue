<script setup lang="ts">
import Modal from '@/components/Modal.vue';
import TheTable from '@/components/TheTable.vue';
import Btn from '@/components/button/Btn.vue';
import InputFilter from '@/components/form/InputFilter.vue';
import SelectForm from '@/components/form/SelectForm.vue';
import useAuth from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import { IUser } from '@/types';
import { clean } from '@/utils/query-params';
import toast from '@/utils/toast';
import { Link, router, useForm } from '@inertiajs/vue3';
import { IconEdit, IconEye, IconLock } from '@tabler/icons-vue';
import { useTimeAgo, watchDebounced } from '@vueuse/core';
import { Form } from 'vee-validate';
import { ref } from 'vue';

interface Props {
    users: any;
    roles: any;
    status: string[];
    resetPasswordUrlIndex?: string;
}

const props = defineProps<Props>();

const openModal = ref(false);
const { can } = useAuth();

const form = useForm({
    id: '',
    name: '',
    username: '',
    role: '',
    status: '',
});

function edit(item: IUser) {
    form.id = item.id;
    form.name = item.name;
    form.username = item.username;
    form.role = item.roles?.length ? item.roles[0]?.name : '';
    form.status = item.status;
    openModal.value = true;
}

function resetValues() {
    document.getElementById('reset-user-form')?.click();
    openModal.value = false;
}

function submit() {
    form.put(route('dashboard.users.update', form.id), {
        onSuccess: () => {
            resetValues();
            toast.success('Actualizado');
        },
        onError: (response) => {
            toast.error(response.message);
        },
    });
}

const generatingUrl = ref(false);
const openPasswordModal = ref(false);

function reset(username: string) {
    generatingUrl.value = true;
    openPasswordModal.value = true;

    router.reload({
        only: ['resetPasswordUrlIndex'],
        data: {
            username: username,
        },
        onFinish: () => {
            generatingUrl.value = false;
        },
    });
}

function resetPasswordValues() {
    openPasswordModal.value = false;
    generatingUrl.value = false;
}

function copyToClipboard() {
    if (props.resetPasswordUrlIndex)
        navigator.clipboard.writeText(props.resetPasswordUrlIndex).then(() => {
            toast.success('Enlace copiado al portapapeles');
        });
}

const urlSearchParams = new URLSearchParams(window.location.search);

const queryParams = ref({
    name: urlSearchParams.get('name') || '',
    role: urlSearchParams.get('role') || '',
    status: urlSearchParams.get('status') || '',
});

watchDebounced(
    () => queryParams.value,
    (newParams) => {
        router.get(
            route('dashboard.users.index'),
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
</script>

<template>
    <AppLayout title="Usuarios">
        <Modal :isOpen="openModal" title="Usuario">
            <Form @submit="submit">
                <div class="flex flex-col gap-4 py-4">
                    <div>{{ form.name }} ({{ form.username }})</div>

                    <SelectForm text="Rol" name="rol" v-model="form.role" rules="required">
                        <option value="">Seleccionar rol</option>
                        <option v-for="(item, index) in roles" :key="index" :value="item.name">
                            {{ item.name }}
                        </option>
                    </SelectForm>

                    <SelectForm text="Estado" name="estado" v-model="form.status" rules="required">
                        <option value="">Seleccionar estado</option>
                        <option v-for="(item, index) in status" :key="index" :value="item">
                            {{ item }}
                        </option>
                    </SelectForm>
                </div>

                <div class="modal-action">
                    <button id="reset-user-form" type="reset"></button>
                    <Btn text="Cancelar" is-secondary @click.stop="resetValues" />
                    <Btn :loading="form.processing" type="submit" text="Guardar" />
                </div>
            </Form>
        </Modal>

        <Modal :isOpen="openPasswordModal" title="Restablecer contraseña">
            <div class="mt-2 mb-4">Este enlace debe ser enviado al usuario y es válido por 30 minutos desde su generación.</div>

            <div v-if="generatingUrl" class="my-8 text-center text-gray-400">Generando enlace...</div>

            <template v-else-if="resetPasswordUrlIndex">
                <div class="mb-4 overflow-x-auto rounded-xl bg-gray-100 p-4 text-sm">
                    {{ resetPasswordUrlIndex }}
                </div>
            </template>

            <div class="modal-action">
                <Btn text="Cerrar" is-secondary @click.stop="resetPasswordValues" />
                <Btn text="Copiar" @click="copyToClipboard" />
            </div>
        </Modal>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <InputFilter v-model="queryParams.name" name="name" text="Nombre" placeholder="ej. Kenet Picado" type="search" />

            <InputFilter mode="select" text="Rol" name="rol" v-model="queryParams.role">
                <option value="">Todos</option>
                <option v-for="(item, index) in roles" :key="index" :value="item.name">
                    {{ item.name }}
                </option>
            </InputFilter>

            <InputFilter mode="select" text="Estado" name="status" v-model="queryParams.status">
                <option value="">Todos</option>
                <option v-for="(item, index) in status" :key="index" :value="item">
                    {{ item }}
                </option>
            </InputFilter>
        </div>

        <TheTable>
            <template #header>
                <th>Nombre</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Última actividad</th>
                <th>Préstamos asignados</th>
                <th>Acciones</th>
            </template>
            <template #body>
                <tr v-if="!users.data.length">
                    <td colspan="7" class="text-center text-gray-400">No hay datos que mostrar</td>
                </tr>
                <tr v-for="(item, index) in users.data" :key="index" class="hover:bg-gray-50">
                    <td>
                        {{ item.name }}
                    </td>
                    <td>
                        {{ item.username }}
                    </td>
                    <td>
                        {{ item.roles.length ? item.roles[0]?.name : 'Sin tipo' }}
                    </td>
                    <td>
                        {{ item.status }}
                    </td>
                    <td class="text-gray-400">
                        {{ item.last_activity ? useTimeAgo(item.last_activity).value : 'Nunca' }}
                    </td>
                    <td>
                        {{ item.assigned_loans_count }}
                    </td>
                    <td>
                        <div class="flex w-full items-center gap-4">
                            <Link :href="route('dashboard.users.show', item.id)">
                                <IconEye />
                            </Link>
                            <button v-if="can('EDITAR USUARIO')" type="button" class="cursor-pointer" @click="edit(item)">
                                <IconEdit />
                            </button>
                            <button v-if="can('RESTABLECER CONTRASENA')" type="button" class="cursor-pointer" @click="reset(item.username)">
                                <IconLock />
                            </button>
                        </div>
                    </td>
                </tr>
            </template>
        </TheTable>
    </AppLayout>
</template>
