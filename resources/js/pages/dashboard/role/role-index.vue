<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import TheTable from '@/components/TheTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import toast from '@/utils/toast';
import { useForm } from '@inertiajs/vue3';

interface Props {
    roles: any;
    permissions: any;
    auth: any;
}

defineProps<Props>();

const syncForm = useForm({});

const updateForm = useForm({
    roles: [],
});

function onSubmit(roles: any) {
    updateForm.roles = roles;

    updateForm.put(route('dashboard.roles.update'), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            toast.success('Actualizado correctamente');
        },
        onError: (response) => {
            toast.error(response.message);
        },
    });
}

function syncRolePermission() {
    syncForm.post(route('dashboard.roles.store'), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            toast.success('Ejecutando sincronización de permisos');
        },
        onError: (response) => {
            toast.error(response.message);
        },
    });
}
</script>

<template>
    <AppLayout title="Roles">
        <template #action>
            <Btn v-if="auth.roles?.includes('ROOT')" text="Actualizar permisos" @click="syncRolePermission" :loading="syncForm.processing" />
        </template>

        <TheTable>
            <template #header>
                <th>Permiso</th>
                <th v-for="role in roles" :key="role.id">
                    {{ role.name }}
                </th>
            </template>
            <template #body>
                <template v-for="(group, key) in permissions" :key="group.name">
                    <tr>
                        <th>
                            {{ key }}
                        </th>
                    </tr>
                    <tr v-for="permission in group" :key="permission.id">
                        <td>
                            {{ permission.name }}
                        </td>
                        <td v-for="role in roles" :key="role.id">
                            <input type="checkbox" v-model="role.permissions" :value="permission.name" class="checkbox checkbox-neutral" />
                        </td>
                    </tr>
                </template>
            </template>
        </TheTable>

        <div class="mt-4 flex justify-end gap-4">
            <Btn text="Cancelar" is-secondary />
            <Btn text="Guardar" @click.prevent="onSubmit(roles)" />
        </div>
    </AppLayout>
</template>
