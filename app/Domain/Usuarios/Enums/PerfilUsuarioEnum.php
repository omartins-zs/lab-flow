<?php

declare(strict_types=1);

namespace App\Domain\Usuarios\Enums;

enum PerfilUsuarioEnum: string
{
    case ADMIN = 'admin';
    case MEDICO = 'medico';
    case RECEPCIONISTA = 'recepcionista';
    case TECNICO = 'tecnico';
}
