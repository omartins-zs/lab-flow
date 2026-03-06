<?php

declare(strict_types=1);

use App\Domain\Exames\Models\Exame;
use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Exames\Strategies\EstrategiaAtraso;

it('retorna 0 pontos se o exame ainda não foi coletado', function () {
    $requisicao = new RequisicaoExame([
        'coletado_em' => null,
        'finalizado_em' => null,
    ]);

    $estrategia = new EstrategiaAtraso;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(0);
});

it('retorna 0 pontos se o exame já foi finalizado', function () {
    $requisicao = new RequisicaoExame([
        'coletado_em' => now()->subDay(),
        'finalizado_em' => now(),
    ]);

    $estrategia = new EstrategiaAtraso;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(0);
});

it('retorna 0 pontos se as horas não extrapolaram o SLA limite (max_processing_hours)', function () {
    $exame = new Exame(['horas_maximas_processamento' => 48]);

    // Coletado há 40 horas atras (Dentro do SLA de 48h)
    $requisicao = new RequisicaoExame([
        'coletado_em' => now()->subHours(40),
        'finalizado_em' => null,
    ]);
    $requisicao->setRelation('exame', $exame);

    $estrategia = new EstrategiaAtraso;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(0);
});

it('aplica multiplicador de 5 pontos por hora de atraso se ultrapassou o tempo máximo', function () {
    $exame = new Exame(['horas_maximas_processamento' => 24]);

    // Coletado há 26 horas atras (+2 horas de atraso = 10 pontos)
    $requisicao = new RequisicaoExame([
        'coletado_em' => now()->subHours(26)->subMinutes(10), // pra garantir precisão no diffInHours
        'finalizado_em' => null,
    ]);
    $requisicao->setRelation('exame', $exame);

    $estrategia = new EstrategiaAtraso;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(10);
});
