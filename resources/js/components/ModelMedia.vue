<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import Modal from '@/components/Modal.vue';
import useAuth from '@/composables/useAuth';
import toast from '@/utils/toast';
import { useForm } from '@inertiajs/vue3';
import { useFileDialog } from '@vueuse/core';
import { ref } from 'vue';

const props = defineProps<{
    modelType: 'Entity' | 'Loan';
    modelId: number;
    media: any;
    collection: string;
}>();

const openModal = ref(false);
const previewFile = ref();
const { can } = useAuth();

const permissions = {
    create: props.modelType === 'Entity' ? can('AGREGAR ARCHIVOS A CLIENTES') : can('AGREGAR ARCHIVOS A PRESTAMOS'),
    delete: props.modelType === 'Entity' ? can('ELIMINAR ARCHIVOS DE CLIENTES') : can('ELIMINAR ARCHIVOS DE PRESTAMOS'),
    download: can('DESCARGAR ARCHIVOS'),
};

const { open, reset, onChange } = useFileDialog({
    accept: 'image/*', // Set to accept only image files
    directory: false,
});

const form = useForm<any>({
    file: undefined,
    model_type: props.modelType,
    model_id: props.modelId,
    collection: props.collection,
});

onChange((files) => {
    if (files?.length) {
        form.file = files[0];

        form.post(route('dashboard.media.store'), {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                toast.success('Archivo subido exitosamente.');
                //reload the media list
            },
            onError: (response: any) => {
                toast.error(Object.values(response)[0]);
            },
            onFinish: () => {
                reset();
                form.file = undefined;
            },
        });
    }
});

function previewThisFile(file: any) {
    previewFile.value = file;
    openModal.value = true;
}

function confirmDeleteFile(file: any) {
    if (confirm('¿Estás seguro de que deseas eliminar este archivo?')) {
        form.delete(route('dashboard.media.destroy', file.id), {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                toast.success('Archivo eliminado exitosamente.');
                openModal.value = false;
            },
            onError: (response: any) => {
                toast.error(Object.values(response)[0]);
            },
        });
    }
}
</script>

<template>
    <div class="mb-4">
        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 class="text-lg font-bold">Archivos</h2>
            <Btn v-if="permissions.create" text="Nuevo" @click="open" />
        </div>

        <Modal :isOpen="openModal" title="Detalles de archivo">
            <div>
                <div v-if="previewFile" class="flex flex-col gap-4 p-4">
                    <img
                        v-if="previewFile.mime_type.includes('image')"
                        :src="previewFile.original_url"
                        alt="Preview"
                        class="max-h-[400px] object-contain"
                    />
                </div>

                <div class="modal-action">
                    <Btn text="Cerrar" is-secondary @click.prevent="openModal = false" />
                    <button
                        v-if="permissions.delete"
                        @click.prevent="confirmDeleteFile(previewFile)"
                        type="button"
                        class="btn btn-soft btn-secondary min-w-26"
                    >
                        Eliminar
                    </button>
                    <a v-if="previewFile && permissions.download" :href="previewFile.original_url" download>
                        <Btn text="Descargar" />
                    </a>
                </div>
            </div>
        </Modal>

        <div v-if="!media.length" class="text-center text-gray-400">No hay archivos disponibles</div>

        <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
            <div v-for="file in media" :key="file.id">
                <img
                    v-if="file.mime_type.includes('image')"
                    :src="file.original_url"
                    alt=""
                    class="aspect-square cursor-pointer rounded-xl border border-gray-200 object-cover"
                    @click="previewThisFile(file)"
                />
            </div>
        </div>
    </div>
</template>
