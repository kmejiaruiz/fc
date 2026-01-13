import { createToaster } from '@meforma/vue-toaster';

const toast = createToaster({
    position: 'bottom',
    duration: 3000,
    maxToasts: 2,
    pauseOnHover: false,
});

export function responseError(response: any) {
    return toast.error(Object.values(response)[0] as string);
}
export default toast;
