import { IUser } from '@/types';
import { usePage } from '@inertiajs/vue3';

export default function useAuth() {
    const page = usePage();

    const user = page.props?.auth as IUser;
    const DEFAULT_CURRENCY = user.company?.default_currency || 'USD';
    const EXCHANGE_RATE = user.company?.exchange_rate;
    const IS_MULTI_CURRENCY = !user.company?.billing_currency;

    const permissions = user.permissions;
    const roles = user.roles || [];

    function can(permission: string): boolean {
        return true;
        return permissions.includes(permission);
    }

    function hasRole(role: string): boolean {
        return roles.includes(role);
    }

    return { can, hasRole, user, DEFAULT_CURRENCY, EXCHANGE_RATE, IS_MULTI_CURRENCY };
}
