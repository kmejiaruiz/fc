<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import SelectForm from '@/components/form/SelectForm.vue';
import Modal from '@/components/Modal.vue';
import TheTable from '@/components/TheTable.vue';
import useAuth from '@/composables/useAuth';
import toast from '@/utils/toast';
import { useForm } from '@inertiajs/vue3';
import { IconTrash } from '@tabler/icons-vue';
import { Form } from 'vee-validate';
import { ref } from 'vue';

interface Props {
    loan: any;
    users: any;
}

const props = defineProps<Props>();
const openModal = ref(false);
const { can } = useAuth();

const form = useForm({
    user_id: '',
});

function resetValues() {
    document.getElementById('reset-cobrador-form')?.click();
    openModal.value = false;
}

function submit() {
    form.post(route('dashboard.loans.users.store', props.loan.id), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            toast.success('Guardado');
            resetValues();
        },
        onError: () => {
            toast.error('Error al asignar el cobrador');
        },
    });
}

function confirmDeleteUser(userId: number) {
    if (confirm('¿Estás seguro de que deseas eliminar este cobrador?')) {
        form.delete(route('dashboard.loans.users.destroy', [props.loan.id, userId]), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                toast.success('Eliminado');
                resetValues();
            },
            onError: () => {
                toast.error('Error al eliminar el cobrador');
            },
        });
    }
}
</script>

<template>
    <div class="mb-8">
        <Modal :isOpen="openModal" title="Asignar cobrador a préstamo">
            <Form @submit="submit">
                <div class="flex flex-col gap-4 py-4">
                    <SelectForm text="Cobrador" name="cobrador" v-model="form.user_id" rules="required">
                        <option value="">Seleccionar cobrador</option>
                        <option v-for="(item, index) in users" :key="index" :value="item.id">{{ item.name }} ({{ item.username }})</option>
                    </SelectForm>
                </div>

                <div class="modal-action">
                    <button id="reset-cobrador-form" type="reset"></button>
                    <Btn text="Cancelar" is-secondary @click.prevent="resetValues" />
                    <Btn :loading="form.processing" type="submit" text="Guardar" />
                </div>
            </Form>
        </Modal>

        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 class="text-lg font-bold">Cobradores asignados</h2>
            <Btn v-if="can('AGREGAR COBRADOR A PRESTAMO')" text="Nuevo" @click.prevent="openModal = true" />
        </div>

        <div class="hidden md:block">
            <TheTable>
                <template #header>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </template>
                <template #body>
                    <tr v-if="!loan.users.length">
                        <td colspan="5" class="text-center text-gray-400">No hay datos que mostrar</td>
                    </tr>
                    <tr v-for="(item, index) in loan.users" :key="item.id">
                        <td>
                            {{ index + 1 }}
                        </td>
                        <td>
                            {{ item.name }}
                        </td>
                        <td>
                            {{ item.username }}
                        </td>
                        <td>
                            {{ item.status }}
                        </td>
                        <td>
                            <button
                                v-if="can('ELIMINAR COBRADOR DE PRESTAMO')"
                                type="button"
                                class="cursor-pointer"
                                @click.prevent="confirmDeleteUser(item.id)"
                            >
                                <IconTrash />
                            </button>
                        </td>
                    </tr>
                </template>
            </TheTable>
        </div>

        <div class="flex flex-col gap-4 md:hidden">
            <div v-if="!loan.users.length" class="text-center text-gray-400">No hay datos que mostrar</div>
            <div v-for="user in loan.users" :key="user.id" class="card bg-white shadow">
                <div class="card-body p-4">
                    <div class="card-title mb-2 w-full">
                        <div class="flex w-full items-center justify-between">
                            <span class="font-semibold">{{ user.name }}</span>
                            <span class="text-sm font-normal">
                                {{ user.username }}
                            </span>
                        </div>
                    </div>

                    <div class="badge badge-ghost mb-1">
                        {{ user.status }}
                    </div>

                    <div v-if="can('ELIMINAR COBRADOR DE PRESTAMO')" class="card-actions flex items-center justify-end gap-4">
                        <Btn text="Eliminar" @click.prevent="confirmDeleteUser(user)" is-secondary />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
