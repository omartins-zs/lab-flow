<?php

declare(strict_types=1);

namespace App\Domain\Exames\Strategies;

use App\Domain\Exames\Models\RequisicaoExame;

interface EstrategiaCalculoPrioridade
{
    /**
     * Calcula o incremento ou valor base da prioridade focado na regra especifica.
     */
    public function calcular(RequisicaoExame $requisicao): int;
}
