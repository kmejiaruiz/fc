import { Currency } from '@/types';

export const convertAmount = (amount: number, from: Currency, to: Currency, rate: number): number => {
    if (from === to) return amount;
    return to === 'NIO' ? amount * rate : amount / rate;
};
