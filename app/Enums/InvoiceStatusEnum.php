<?php

namespace App\Enums;

enum InvoiceStatusEnum: string
{
    case EMITIDO = 'EMITIDO';
    case PARCIAL = 'PARCIAL';
    case PAGADO = 'PAGADO';
    case ANULADO = 'ANULADO';
}
