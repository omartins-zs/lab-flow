<?php

declare(strict_types=1);

use App\Domain\Exames\Enums\TipoExameEnum;
use App\Domain\Exames\Models\Exame;
use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Exames\Strategies\EstrategiaExameCritico;

it('retorna prioridade_base pura se o exame não for crítico', function () {
    $exame = new Exame([
        'tipo' => TipoExameEnum::COMUM,
        'prioridade_base' => 10,
    ]);

    $requisicao = new RequisicaoExame;
    $requisicao->setRelation('exame', $exame);

    $estrategia = new EstrategiaExameCritico;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(10);
});

it('dobra a prioridade base para exames do tipo crítico', function () {
    $exame = new Exame([
        'tipo' => TipoExameEnum::CRITICO,
        'prioridade_base' => 15,
    ]);

    $requisicao = new RequisicaoExame;
    $requisicao->setRelation('exame', $exame);

    $estrategia = new EstrategiaExameCritico;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(30); // 15 * 2
});

it('retorna 0 se a requisição não possuir um exame associado (segurança)', function () {
    $requisicao = new RequisicaoExame;

    $estrategia = new EstrategiaExameCritico;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(0);
});
