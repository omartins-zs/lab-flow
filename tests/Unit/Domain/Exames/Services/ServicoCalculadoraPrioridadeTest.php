<?php

declare(strict_types=1);

use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Exames\Services\ServicoCalculadoraPrioridade;
use App\Domain\Exames\Strategies\EstrategiaCalculoPrioridade;

it('soma corretamente a prioridade de múltiplas estratégias registradas e salva no banco', function () {

    // Mock Estrategia 1 = retorna 15 pontos
    $estrategia1 = Mockery::mock(EstrategiaCalculoPrioridade::class);
    $estrategia1->shouldReceive('calcular')->once()->andReturn(15);

    // Mock Estrategia 2 = retorna 5 pontos
    $estrategia2 = Mockery::mock(EstrategiaCalculoPrioridade::class);
    $estrategia2->shouldReceive('calcular')->once()->andReturn(5);

    // Mock da Model pra escutar o metodo save sem conectar no banco
    $requisicaoMock = Mockery::mock(RequisicaoExame::class)->makePartial();
    $requisicaoMock->shouldReceive('save')->once()->andReturn(true);

    $calculadora = new ServicoCalculadoraPrioridade($estrategia1, $estrategia2);

    $calculadora->calcularESalvar($requisicaoMock);

    expect($requisicaoMock->prioridade_calculada)->toBe(20);
});

afterEach(function () {
    Mockery::close();
});
