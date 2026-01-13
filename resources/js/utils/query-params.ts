export function clean(params: any) {
    return Object.fromEntries(Object.entries(params).filter(([key, value]) => value && key !== 'page' && key !== 'perPage')) as Record<
        string,
        string | number
    >;
}
