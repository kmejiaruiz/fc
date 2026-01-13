<?php

namespace App\Enums;

enum UserRoleEnum: string
{
    case ROOT = 'ROOT';
    case GERENTE_GENERAL = 'GERENTE_GENERAL';

    case CAJERO = 'CAJERO';

    case GESTOR_DE_COBRO = 'GESTOR_DE_COBRO';
}
