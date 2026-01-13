import { format } from '@formkit/tempo';

export const CURRENCY_FORMAT_OPTIONS = {
    style: 'currency',
    currency: 'NIO',
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
};

export const formatMoney = (value: number | string, currency: 'NIO' | 'USD'): string => {
    const amount = typeof value === 'string' ? parseFloat(value) : value;

    return (
        currency +
        ' ' +
        amount.toLocaleString('es-NI', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        })
    );
};

export const formatDate = (date: Date): string => {
    return format(date, { date: 'short', time: 'short' }, 'es-NI');
};
