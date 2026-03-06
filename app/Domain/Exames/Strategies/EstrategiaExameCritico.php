<?php

declare(strict_types=1);

namespace App\Domain\Exames\Strategies;

use App\Domain\Exames\Enums\TipoExameEnum;
use App\Domain\Exames\Models\RequisicaoExame;

class EstrategiaExameCritico implements EstrategiaCalculoPrioridade
{
    public function calcular(RequisicaoExame $requisicao): int
    {
        $exame = $requisicao->exame;

        if ($exame && $exame->tipo === TipoExameEnum::CRITICO) {
            return $exame->prioridade_base * 2; // Multiplicador pesado para exames críticos
        }

        return $exame ? $exame->prioridade_base : 0;
    }
}
