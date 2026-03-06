<?php

declare(strict_types=1);

namespace App\Domain\Exames\Strategies;

use App\Domain\Exames\Models\RequisicaoExame;
use Carbon\Carbon;

class EstrategiaPacienteIdoso implements EstrategiaCalculoPrioridade
{
    private const IDADE_CORTE = 65;

    private const BONUS_PRIORIDADE = 20;

    public function calcular(RequisicaoExame $requisicao): int
    {
        $paciente = $requisicao->paciente;

        if (!$paciente || !$paciente->data_nascimento) {
            return 0;
        }

        $idade = Carbon::parse($paciente->data_nascimento)->age;

        if ($idade >= self::IDADE_CORTE) {
            return self::BONUS_PRIORIDADE;
        }

        return 0;
    }
}
