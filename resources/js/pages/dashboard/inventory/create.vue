<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputForm from '@/components/form/InputForm.vue';
import SelectForm from '@/components/form/SelectForm.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { IconPlus, IconTrash } from '@tabler/icons-vue';
import { Form } from 'vee-validate';
import { computed } from 'vue';

const units = [
    { label: 'Unidad', value: 'UNIDAD' },
    { label: 'Litro', value: 'LITRO' },
    { label: 'Metro', value: 'METRO' },
    { label: 'Kilogramo', value: 'KILO' },
];

const form = useForm({
    code: '',
    name: '',
    product_type: 'BASICO',

    has_variants: false,

    variants: [] as Array<{
        size: string;
    }>,

    initial_lot: {
        enabled: true,
        quantity: '',
        unit_cost: '',
        unit_base: 'UNIDAD',
    },
});

/* ───── Computed helpers ───── */
const isBasic = computed(() => form.product_type === 'BASICO');
const isMeasure = computed(() => form.product_type === 'MEDIDA');
const noInventory = computed(() => form.product_type === 'SIN_CANTIDADES');

/* ───── Variants helpers ───── */
function addVariant() {
    form.variants.push({ size: '' });
}

function removeVariant(index: number) {
    form.variants.splice(index, 1);
}

/* ───── Submit ───── */
function submit() {
    form.post(route('dashboard.inventario.store'));
}
</script>

<template>
    <AppLayout title="Agregar producto">
        <Form @submit="submit">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <div class="flex flex-col gap-4 rounded-lg bg-white p-6 shadow lg:col-span-2">
                    <div class="text-xs font-bold text-gray-400 uppercase">Datos del producto</div>
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        <InputForm v-model="form.code" name="code" text="Código" rules="required" placeholder="ej. PROD-001" />
                        <InputForm v-model="form.name" name="name" text="Nombre" rules="required" placeholder="ej. Camiseta azul" />

                        <SelectForm text="Tipo" name="product_type" v-model="form.product_type" rules="required">
                            <option value="">Seleccionar</option>
                            <option value="BASICO">Básico</option>
                            <option value="MEDIDA">Por medida</option>
                            <option value="SIN_CANTIDADES">Sin cantidades</option>
                        </SelectForm>
                    </div>
                </div>
            </div>

            <!-- ───── Datos del producto ───── -->

            <!-- ───── Variantes (solo básicos) ───── -->
            <div v-if="isBasic" class="space-y-4 border-t pt-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" v-model="form.has_variants" />
                    <span>Este producto tiene variantes (ej: tallas)</span>
                </label>

                <div v-if="form.has_variants" class="space-y-3">
                    <div v-for="(variant, index) in form.variants" :key="index" class="flex items-center gap-2">
                        <InputForm :name="`variants.${index}.size`" text="Talla" placeholder="S, M, L..." v-model="variant.size" />

                        <button type="button" class="text-red-600" @click="removeVariant(index)">
                            <IconTrash size="20" />
                        </button>
                    </div>

                    <Btn type="button" variant="secondary" @click="addVariant">
                        <IconPlus size="18" />
                        Agregar talla
                    </Btn>
                </div>
            </div>

            <!-- ───── Inventario inicial ───── -->
            <div v-if="!noInventory" class="space-y-4 border-t pt-4">
                <h2 class="text-lg font-semibold">Inventario inicial</h2>

                <label class="flex items-center gap-2">
                    <input type="checkbox" v-model="form.initial_lot.enabled" />
                    <span>Registrar inventario inicial</span>
                </label>

                <div v-if="form.initial_lot.enabled" class="space-y-4">
                    <InputForm name="initial_lot.quantity" text="Cantidad inicial" type="number" v-model="form.initial_lot.quantity" />

                    <InputForm name="initial_lot.unit_cost" text="Costo unitario" type="number" v-model="form.initial_lot.unit_cost" />

                    <SelectForm
                        v-if="isMeasure"
                        name="initial_lot.unit_base"
                        label="Unidad base"
                        v-model="form.initial_lot.unit_base"
                        :options="units"
                    />
                </div>
            </div>

            <!-- ───── Submit ───── -->
            <div class="pt-6">
                <Btn type="submit" :loading="form.processing"> Guardar </Btn>
            </div>
        </Form>
    </AppLayout>
</template>
