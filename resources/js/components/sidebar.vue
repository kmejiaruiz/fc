<template>
    <ul class="menu text-base-content min-h-full w-64 space-y-1 border-r border-gray-200 bg-white p-4">
        <img :src="config.logo" alt="" class="mx-auto my-4 h-[4rem] w-auto" />

        <li v-for="(item, index) in items.filter((r: SidebarItem) => r.show)" :key="index">
            <Link
                v-if="item.route"
                :href="route(item.route)"
                :data="item.params"
                class="flex items-center gap-4"
                :class="{
                    'menu-active': route().current(item.route) || item.children?.includes(route().current() as string),
                }"
            >
                <component v-if="item.icon" :is="item.icon" size="25"></component>
                <span>{{ item.name }}</span>
            </Link>

            <span v-else class="menu-title mt-2"> {{ item.name }} {{ route().current() }} </span>
        </li>
    </ul>
</template>

<script setup lang="ts">
import useAuth from '@/composables/useAuth';
import { config } from '@/config';
import type { SidebarItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { IconBuildingBank, IconCategory, IconDashboard, IconInvoice, IconUserCog, IconUsers } from '@tabler/icons-vue';

const { can, hasRole } = useAuth();

const items: SidebarItem[] = [
    {
        name: 'Inicio',
        route: 'dashboard.index',
        icon: IconDashboard,
        show: true,
    },
    {
        name: 'Usuarios',
        route: 'dashboard.users.index',
        icon: IconUserCog,
        show: can('VER USUARIOS'),
    },
    {
        name: 'Facturas',
        route: 'dashboard.facturas.index',
        icon: IconInvoice,
        show: true,
        children: ['dashboard.facturas.show', 'dashboard.facturas.create', 'dashboard.facturas.edit'],
    },
    {
        name: 'Cuentas',
        route: 'dashboard.cuentas-bancarias.index',
        icon: IconBuildingBank,
        show: true,
    },
    {
        name: 'Series',
        route: 'dashboard.series.index',
        icon: IconCategory,
        show: true,
    },
    {
        name: 'Entidades',
        route: 'dashboard.entidades.index',
        icon: IconUsers,
        show: true,
    },
    // {
    //     name: 'Inventario',
    //     route: 'dashboard.inventario.index',
    //     icon: IconBox,
    //     show: true,
    // },
];
</script>
