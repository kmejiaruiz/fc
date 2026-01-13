<script setup lang="ts">
import TheTable from '@/components/TheTable.vue';
import Btn from '@/components/button/Btn.vue';
import Paginator from '@/components/paginator.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { IconEdit, IconEye } from '@tabler/icons-vue';

interface Props {
    products: any;
    stats: any;
}

defineProps<Props>();
</script>

<template>
    <AppLayout title="Inventario">
        <template #action>
            <Link :href="route('dashboard.inventario.create')">
                <Btn text="Crear" />
            </Link>
        </template>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-4">
            <div v-for="(item, index) in stats" :key="index" class="stats bg-white shadow">
                <div class="stat">
                    <div class="stat-title">{{ item.title }}</div>
                    <div class="stat-value text-base">{{ item.value }}</div>
                    <div v-if="item.description" class="stat-desc">{{ item.description }}</div>
                </div>
            </div>
        </div>

        <TheTable>
            <template #header>
                <th>Producto</th>
                <th>Talla</th>
                <th>Lote</th>
                <th>Cantidad disponible</th>
                <th>Costo unitario</th>
                <td>Acciones</td>
            </template>

            <template #body>
                <tr v-if="!products.data.length">
                    <td colspan="5" class="text-center text-gray-400">No hay datos que mostrar</td>
                </tr>

                <tr v-for="item in products.data" :key="item.code">
                    <td>{{ item.name }}</td>
                    <td>{{ item.product_variants }}</td>
                    <td>{{ item.product_type }}</td>
                    <td>{{ item.variants_count ?? 0 }}</td>
                    <td class="flex gap-2">
                        <Link :href="route('dashboard.inventory.show', item.code)" class="btn btn-sm">
                            <IconEye />
                        </Link>
                        <Link :href="route('dashboard.inventory.edit', item.code)" class="btn btn-ghost btn-sm">
                            <IconEdit />
                        </Link>
                    </td>
                </tr>
            </template>
        </TheTable>

        <Paginator
            :current="products.current_page"
            :prev="products.prev_page_url"
            :next="products.next_page_url"
            :pages="products.links.length - 2"
        />
    </AppLayout>
</template>
