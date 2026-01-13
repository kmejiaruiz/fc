<?php

namespace App\Enums;

enum PaymentMethodEnum: string
{
    case EFECTIVO = 'EFECTIVO';
    case TRANSFERENCIA = 'TRANSFERENCIA';
    case TARJETA = 'TARJETA';

    public static function requiresBankAccount(): array
    {
        return [
            self::TRANSFERENCIA->value,
            self::TARJETA->value,
        ];
    }
}
