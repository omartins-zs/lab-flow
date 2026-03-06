<?php

declare(strict_types=1);

namespace App\Domain\Exames\Enums;

enum NivelUrgenciaEnum: string
{
    case URGENTE = 'urgente';
    case ROTINA = 'rotina';
    case ACOMPANHAMENTO = 'acompanhamento';
}
