<script setup lang="ts">
import Btn from '@/components/button/Btn.vue';
import InputVee from '@/components/form/InputVee.vue';
import TheTable from '@/components/TheTable.vue';
import useAuth from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Currency, IBankAccount, IEntity, IInvoiceItem } from '@/types';
import { formatMoney } from '@/utils/format';
import toast, { responseError } from '@/utils/toast';
import { Link, router, useForm as useInertiaForm } from '@inertiajs/vue3';
import { IconMinus, IconPlus, IconTrash } from '@tabler/icons-vue';
import Multiselect from '@vueform/multiselect';
import { useForm } from 'vee-validate';
import { computed, ref } from 'vue';
import InvoiceItemForm from './partials/invoice-item-form.vue';

const { methods } = defineProps<{
    series: any;
    currencies: string[];
    methods: string[];
    methods_requiring_account: string[];
    accounts: IBankAccount[];
    entities?: IEntity[];
}>();

const convertAmount = (amount: number, from: Currency, to: Currency, rate: number): number => {
    if (from === to) return amount;
    return to === 'NIO' ? amount * rate : amount / rate;
};

const { user, DEFAULT_CURRENCY, EXCHANGE_RATE, IS_MULTI_CURRENCY } = useAuth();

const form = useInertiaForm({
    entity_id: '',
});

const { handleSubmit, values, isSubmitting } = useForm({
    initialValues: {
        serie_id: '',
        type: 'VENTA',
        currency: DEFAULT_CURRENCY,
        exchange_rate: EXCHANGE_RATE,
        subtotal: 0,
        discount: 0,
        base: 0,
        total: 0,
        notes: '',
        payment_method: {
            original_currency: DEFAULT_CURRENCY,
            original_amount: 0,
            currency: '',
            amount: 0,
            method: methods[0] || '',
            bank_account_id: '',
            reference: '',
        },
    },
});

const items = ref<IInvoiceItem[]>([
    {
        description: 'Servicio adicional',
        quantity: 1,
        original_currency: 'USD',
        original_unit_price: 20,
        original_total_price: 20,
        unit_price: 20,
        total_price: 20,
    },
    {
        description: 'Servicio adicional',
        quantity: 1,
        original_currency: 'USD',
        original_unit_price: 60,
        original_total_price: 60,
        unit_price: 60,
        total_price: 60,
    },
]);

const onSubmit = handleSubmit((values: any) => {
    if (items.value.some((item: IInvoiceItem) => item.original_unit_price <= 0)) {
        toast.error('Todos los items deben tener un precio mayor a 0');
        return;
    }

    form.transform((data) => ({
        ...data,
        ...values,
        ...summary.value,
        items: items.value.map((item: IInvoiceItem) => {
            item.unit_price = convertAmount(item.original_unit_price, item.original_currency, values.currency, values.exchange_rate);
            item.total_price = convertAmount(item.original_total_price, item.original_currency, values.currency, values.exchange_rate);
            return item;
        }),
    })).post(route('dashboard.facturas.store'), {
        onSuccess: () => toast.success('Creado'),
        onError: responseError,
    });
});

const summary = computed(() => {
    const subtotal = items.value.reduce((acc: number, item: IInvoiceItem) => {
        return acc + convertAmount(item.original_total_price, item.original_currency, values.currency, Number(values.exchange_rate));
    }, 0);

    const base = subtotal - (values.discount || 0);

    return {
        subtotal,
        base,
        total: base,
    };
});

function addItem(item: IInvoiceItem) {
    items.value.push(item);
    toast.success('Agregado');

    setTimeout(() => {
        window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
    }, 100);
}

function updateItemQuantity(index: number, mode: 'increment' | 'decrement') {
    const item = items.value[index];

    if (!item || (item.quantity <= 1 && mode === 'decrement')) {
        return;
    }

    if (mode === 'increment') {
        items.value[index].quantity += 1;
    } else if (mode === 'decrement') {
        items.value[index].quantity -= 1;
    }

    item.original_total_price = item.quantity * item.original_unit_price;
}

function onChange(search: string) {
    router.reload({
        only: ['entities'],
        data: { entidad: search },
    });
}
</script>

<template>
    <AppLayout title="Crear factura">
        <form @submit="onSubmit">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-4">
                <div class="flex flex-col gap-4 lg:col-span-2">
                    <div class="flex flex-col gap-4 rounded-lg border border-slate-300 bg-white p-6">
                        <div class="text-xs font-bold uppercase">Datos de la factura</div>

                        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                            <InputVee mode="select" text="Serie" name="serie_id">
                                <option value="">Ninguna</option>
                                <option v-for="serie in series" :key="serie.id" :value="serie.id">{{ serie.prefix }} ({{ serie.name }})</option>
                            </InputVee>

                            <InputVee mode="select" text="Tipo" name="type" rules="required">
                                <option value="">Seleccionar</option>
                                <option value="VENTA">Venta</option>
                                <option value="COMPRA">Compra</option>
                            </InputVee>

                            <InputVee mode="select" v-if="!user.company?.billing_currency" text="Moneda" name="currency" rules="required">
                                <option v-for="currency in currencies" :key="currency" :value="currency">{{ currency }}</option>
                            </InputVee>

                            <InputVee name="discount" text="Descuento" rules="min:0" placeholder="ej. 10" type="number" />

                            <InputVee
                                v-if="items.some((i: IInvoiceItem) => i.original_currency !== values.currency)"
                                name="exchange_rate"
                                text="Precio del dólar (NIO)"
                                rules="required"
                                placeholder="ej. 35.50"
                                type="number"
                            />

                            <InputVee
                                class="lg:col-span-2"
                                name="notes"
                                text="Notas (opcional)"
                                placeholder="ej. Entregar en recepción"
                                mode="textarea"
                            />

                            <div class="lg:col-span-2">
                                <fieldset class="fieldset">
                                    <legend class="fieldset-legend">Asignar a entidad</legend>
                                    <Multiselect
                                        @search-change="onChange"
                                        v-model="form.entity_id"
                                        :options="entities?.map((e: IEntity) => ({ label: e.name, value: e.id }))"
                                        :searchable="true"
                                        placeholder="Escriba para buscar..."
                                        noResultsText="No hay resultados"
                                        noOptionsText="La lista está vacía"
                                        :classes="{
                                            containerActive: 'ring-2 ring-offset-2',
                                            containerOpen: '',
                                            wrapper:
                                                'relative mx-auto w-full flex items-center justify-end box-border cursor-pointer outline-none min-h-[48px]',
                                        }"
                                    >
                                        <template v-slot:option="{ option }">
                                            {{ option.label }}
                                        </template>
                                    </Multiselect>
                                </fieldset>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4">
                        <div class="mt-4 flex items-center justify-between">
                            <div class="text-xs font-bold uppercase">ITEMS DE LA FACTURA</div>
                            <InvoiceItemForm @addItem="addItem" />
                        </div>

                        <TheTable>
                            <template #header>
                                <th>Item</th>
                                <th>Cantidad</th>
                                <th>Precio</th>
                                <td>Total</td>
                                <td></td>
                            </template>
                            <template #body>
                                <tr v-if="!items.length">
                                    <td colspan="5" class="text-center text-gray-400">No hay items agregados</td>
                                </tr>
                                <tr v-for="(item, index) in items" :key="index">
                                    <td>
                                        <div class="w-32 truncate">
                                            {{ item.description }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <button
                                                type="button"
                                                class="btn btn-circle btn-xs btn-error"
                                                @click.prevent="updateItemQuantity(index, 'decrement')"
                                            >
                                                <IconMinus size="16" />
                                            </button>
                                            <span>
                                                <strong>{{ item.quantity }}</strong>
                                            </span>
                                            <button
                                                type="button"
                                                class="btn btn-circle btn-xs btn-neutral"
                                                @click.prevent="updateItemQuantity(index, 'increment')"
                                            >
                                                <IconPlus size="16" />
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <input
                                            type="number"
                                            v-model.number="item.original_unit_price"
                                            class="input"
                                            placeholder="ej. 10"
                                            @input="item.original_total_price = item.quantity * (item.original_unit_price || 0)"
                                        />
                                    </td>
                                    <td>{{ formatMoney(item.original_total_price, item.original_currency) }}</td>
                                    <td>
                                        <button type="button" @click.prevent="items.splice(index, 1)" class="cursor-pointer text-gray-400">
                                            <IconTrash size="20" />
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </TheTable>
                    </div>
                </div>

                <div>
                    <div class="flex flex-col gap-4 rounded-lg border border-slate-300 bg-white p-6">
                        <div class="text-xs font-bold uppercase">MÉTODO DE PAGO</div>

                        <span class="text-sm text-gray-400">
                            Puede seleccionar 'Ninguno' si prefiere emitir la factura ahora y registrar el método de pago posteriormente.
                        </span>

                        <InputVee mode="select" text="Método de pago" name="payment_method.method">
                            <option value="">Ninguno</option>
                            <option v-for="method in methods" :key="method" :value="method">
                                {{ method }}
                            </option>
                        </InputVee>

                        <template v-if="values.payment_method.method">
                            <InputVee v-if="IS_MULTI_CURRENCY" mode="select" text="Moneda" name="payment_method.original_currency" rules="required">
                                <option value="">Seleccionar</option>
                                <option v-for="currency in currencies" :key="currency" :value="currency">
                                    {{ currency }}
                                </option>
                            </InputVee>

                            <InputVee
                                name="payment_method.original_amount"
                                text="Monto"
                                placeholder="ej. 100.00"
                                rules="required|gt:0"
                                type="number"
                            />

                            <template v-if="methods_requiring_account.includes(values.payment_method.method)">
                                <InputVee mode="select" text="Cuenta Bancaria" name="bank_account_id" rules="required">
                                    <option value="">Seleccionar</option>
                                    <option v-for="account in accounts" :key="account.id" :value="account.id">
                                        {{ account.bank_name }} {{ account.number }} ({{ account.currency }})
                                    </option>
                                </InputVee>

                                <InputVee name="reference" text="Referencia" placeholder="ej. 12345678" rules="required" />
                            </template>
                        </template>
                    </div>
                </div>

                <div>
                    <div class="flex flex-col gap-4 rounded-lg border border-slate-300 bg-white p-6">
                        <div class="text-xs font-bold uppercase">RESUMEN</div>

                        <div class="flex justify-between">
                            <div>Subtotal:</div>
                            <div>{{ formatMoney(summary.subtotal, values.currency) }}</div>
                        </div>

                        <div class="flex justify-between">
                            <div>Descuento:</div>
                            <div>{{ formatMoney(values.discount || 0, values.currency) }}</div>
                        </div>

                        <div class="flex justify-between font-bold">
                            <div>Total:</div>
                            <div>{{ formatMoney(summary.total, values.currency) }}</div>
                        </div>

                        <div class="text-sm text-gray-400">Por favor, revise que toda la información esté correcta antes de crear la factura.</div>
                    </div>
                </div>
            </div>

            <div class="modal-action">
                <Link :href="route('dashboard.entidades.index')">
                    <Btn text="Cancelar" is-secondary />
                </Link>
                <Btn :loading="form.processing || isSubmitting" type="submit" text="Crear factura" />
            </div>
        </form>
    </AppLayout>
</template>
