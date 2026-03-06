<?php

declare(strict_types=1);

namespace App\Domain\Exames\Strategies;

use App\Domain\Exames\Models\RequisicaoExame;
use Carbon\Carbon;

class EstrategiaAtraso implements EstrategiaCalculoPrioridade
{
    public function calcular(RequisicaoExame $requisicao): int
    {
        // Se o exame ainda nem foi coletado ou se já terminou, não aplica bônus de atraso de processamento
        if (!$requisicao->coletado_em || $requisicao->finalizado_em) {
            return 0;
        }

        $exame = $requisicao->exame;
        if (!$exame || !$exame->horas_maximas_processamento) {
            return 0;
        }

        $horasDesdeColeta = Carbon::parse($requisicao->coletado_em)->diffInHours(now());

        if ($horasDesdeColeta > $exame->horas_maximas_processamento) {
            // Conta quantas horas passou do prazo SLA e aplica 5 pontos por hora de atraso
            $horasAtraso = $horasDesdeColeta - $exame->horas_maximas_processamento;

            return (int) ($horasAtraso * 5);
        }

        return 0;
    }
}
