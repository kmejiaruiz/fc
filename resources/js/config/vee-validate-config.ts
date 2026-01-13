import { localize, setLocale } from '@vee-validate/i18n';
import es from '@vee-validate/i18n/dist/locale/es.json';
import { all } from '@vee-validate/rules';
import { configure, defineRule } from 'vee-validate';

setLocale('es');

configure({
    //solo mostrar Este campo es obligatorio
    generateMessage: localize({
        es,
    }),
    validateOnBlur: false,
    validateOnChange: false,
    validateOnInput: false,
    validateOnModelUpdate: false,
});

configure({
    generateMessage: localize({
        es: {
            messages: {
                required: 'Este campo es requerido',
                url: 'Debe ser una URL válida',
                min_value: 'El valor mínimo es 0:{min}',
            },
        },
    }),
});

Object.entries(all).forEach(([name, rule]) => {
    defineRule(name, rule);
});

defineRule('password', (value: string) => {
    if (value.length < 8) {
        return 'La contraseña debe tener al menos 8 caracteres';
    }

    if (!/[A-Z]/.test(value)) {
        return 'La contraseña debe contener al menos una letra mayúscula';
    }

    if (!/\d/.test(value)) {
        return 'La contraseña debe contener al menos un número';
    }

    return true;
});

defineRule('gt', (value: number, [target]: [number]) => {
    if (Number(value) > Number(target)) {
        return true;
    }
    return `El valor debe ser mayor que ${target}`;
});
