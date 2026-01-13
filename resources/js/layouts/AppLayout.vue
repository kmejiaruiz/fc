<script setup lang="ts">
import Breadcrumbs from '@/components/Breadcrumbs/Breadcrumbs.vue';
import Sidebar from '@/components/sidebar.vue';
import { Head, Link } from '@inertiajs/vue3';
import { IconLayoutSidebar } from '@tabler/icons-vue';

defineProps<{
    title: string;
    description?: string;
    routes?: any;
}>();
</script>

<template>
    <div id="modals"></div>

    <div class="drawer lg:drawer-open">
        <Head :title="title" />

        <input id="sidebar" type="checkbox" class="drawer-toggle" />

        <div class="drawer-content min-h-screen w-full bg-gray-50">
            <header class="mx-auto flex w-full items-center justify-between border-b border-gray-100 bg-white px-6 py-4 shadow">
                <section>
                    <label for="sidebar" class="drawer-button lg:hidden">
                        <IconLayoutSidebar size="25" />
                    </label>
                </section>

                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                        <div class="w-10 rounded-full">
                            <img alt="Profile" src="/profile.avif" />
                        </div>
                    </div>
                    <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-52 space-y-1 shadow">
                        <li>
                            <Link :href="route('dashboard.profile.index')" class="p-2"> Perfil </Link>
                        </li>
                        <li>
                            <Link href="/logout" method="post" as="button" class="p-2">Salir</Link>
                        </li>
                    </ul>
                </div>
            </header>

            <main class="p-4">
                <Breadcrumbs v-if="routes" :routes="routes" class="w-full" />

                <!--                <div v-if="!user.verified_at" class="my-4 w-full rounded-md bg-yellow-100 p-4 text-sm text-yellow-800">-->
                <!--                    <p class="mb-4">-->
                <!--                        <span class="font-bold">Verificación pendiente.</span>-->
                <!--                        Para acceder a todas las funciones, es necesario validar tu dirección de correo electrónico. Te hemos enviado un enlace de confirmación.-->
                <!--                    </p>-->

                <!--                    <p>-->
                <!--                        Si no encuentras el mensaje, revisa tu carpeta de spam o [solicita uno nuevo aquí].-->
                <!--                    </p>-->
                <!--                </div>-->

                <div class="mb-4 flex min-h-[48px] items-center justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <h2 v-if="title" class="text-lg font-bold">
                            {{ title }}
                        </h2>
                        <div v-if="description" class="text-sm text-balance text-gray-400">
                            {{ description }}
                        </div>
                    </div>

                    <slot name="action" />
                </div>

                <slot />
            </main>
        </div>

        <div class="drawer-side">
            <label for="sidebar" aria-label="close sidebar" class="drawer-overlay"></label>
            <Sidebar />
        </div>
    </div>
</template>
