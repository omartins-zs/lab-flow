<?php

declare(strict_types=1);

namespace App\Domain\Exames\Services;

use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Exames\Strategies\EstrategiaCalculoPrioridade;

class ServicoCalculadoraPrioridade
{
    /** @var EstrategiaCalculoPrioridade[] */
    private array $estrategias;

    public function __construct(EstrategiaCalculoPrioridade ...$estrategias)
    {
        $this->estrategias = $estrategias;
    }

    /**
     * Calcula e atualiza a prioridade da requisição baseada em múltiplas regras injetadas.
     */
    public function calcularESalvar(RequisicaoExame $requisicao): void
    {
        $prioridadeTotal = 0;

        foreach ($this->estrategias as $estrategia) {
            $prioridadeTotal += $estrategia->calcular($requisicao);
        }

        $requisicao->prioridade_calculada = $prioridadeTotal;
        $requisicao->save();
    }
}
