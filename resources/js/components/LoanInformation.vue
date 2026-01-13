<script setup lang="ts">
import TheTable from '@/components/TheTable.vue';
import { format } from '@formkit/tempo';

interface Props {
    loan: any;
}

defineProps<Props>();
</script>

<template>
    <TheTable is-fixed>
        <template #body>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">ID</td>
                <td>
                    {{ loan.code }}
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Creado</td>
                <td>
                    {{ format(loan.created_at, { date: 'long', time: 'short' }) }}
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Creado por</td>
                <td>{{ loan.user.name }} ({{ loan.user.username }})</td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Autorizado</td>
                <td>
                    <span v-if="loan.authorized_at">{{ format(loan.authorized_at, { date: 'long', time: 'short' }) }} </span>
                </td>
            </tr>
            <tr>
                <td class="border-r border-gray-200 text-gray-400">Autorizado por</td>
                <td>
                    <span v-if="loan.authorized_by"> {{ loan.authorizer.name }} ({{ loan.authorizer.username }}) </span>
                </td>
            </tr>
        </template>
    </TheTable>
</template>
