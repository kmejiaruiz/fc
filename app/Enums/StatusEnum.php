<?php

namespace App\Enums;

enum StatusEnum: string
{
    case ACTIVO = 'ACTIVO';
    case INACTIVO = 'INACTIVO';
    case PENDIENTE = 'PENDIENTE';
}
