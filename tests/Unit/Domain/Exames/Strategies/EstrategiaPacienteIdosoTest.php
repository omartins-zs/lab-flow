<?php

declare(strict_types=1);

use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Exames\Strategies\EstrategiaPacienteIdoso;
use App\Domain\Pacientes\Models\Paciente;
use Carbon\Carbon;

it('retorna 0 pontos se o paciente não tiver data de nascimento', function () {
    $paciente = new Paciente(['data_nascimento' => null]);
    $requisicao = new RequisicaoExame;
    $requisicao->setRelation('paciente', $paciente);

    $estrategia = new EstrategiaPacienteIdoso;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(0);
});

it('retorna 0 pontos para paciente com menos de 65 anos', function () {
    $paciente = new Paciente(['data_nascimento' => Carbon::now()->subYears(60)->format('Y-m-d')]);
    $requisicao = new RequisicaoExame;
    $requisicao->setRelation('paciente', $paciente);

    $estrategia = new EstrategiaPacienteIdoso;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(0);
});

it('adiciona 20 pontos de bônus para paciente com exatos 65 anos', function () {
    $paciente = new Paciente(['data_nascimento' => Carbon::now()->subYears(65)->format('Y-m-d')]);
    $requisicao = new RequisicaoExame;
    $requisicao->setRelation('paciente', $paciente);

    $estrategia = new EstrategiaPacienteIdoso;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(20);
});

it('adiciona 20 pontos de bônus para paciente idoso (+65 anos)', function () {
    $paciente = new Paciente(['data_nascimento' => Carbon::now()->subYears(75)->format('Y-m-d')]);
    $requisicao = new RequisicaoExame;
    $requisicao->setRelation('paciente', $paciente);

    $estrategia = new EstrategiaPacienteIdoso;
    $pontos = $estrategia->calcular($requisicao);

    expect($pontos)->toBe(20);
});
