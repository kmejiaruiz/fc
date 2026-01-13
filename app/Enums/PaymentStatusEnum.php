<?php

namespace App\Enums;

enum PaymentStatusEnum: string
{
    case PAGADO = 'PAGADO';
    case ANULADO = 'ANULADO';
}
