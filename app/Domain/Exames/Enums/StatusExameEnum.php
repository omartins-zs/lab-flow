<?php

declare(strict_types=1);

namespace App\Domain\Exames\Enums;

enum StatusExameEnum: string
{
    case SOLICITADO = 'solicitado';
    case COLETADO = 'coletado';
    case EM_ANALISE = 'em_analise';
    case CONCLUIDO = 'concluido';
}
