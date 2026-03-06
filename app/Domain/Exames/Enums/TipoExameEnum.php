<?php

declare(strict_types=1);

namespace App\Domain\Exames\Enums;

enum TipoExameEnum: string
{
    case CRITICO = 'critico';
    case COMUM = 'comum';
    case ACOMPANHAMENTO = 'acompanhamento';
}
