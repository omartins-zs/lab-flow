<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Exames\Enums\StatusExameEnum;
use App\Domain\Exames\Models\HistoricoStatusExame;
use App\Domain\Exames\Models\RequisicaoExame;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class HistoricoStatusExameFactory extends Factory
{
    protected $model = HistoricoStatusExame::class;

    public function definition(): array
    {
        return [
            'requisicao_exame_id' => RequisicaoExame::factory(),
            'status_anterior' => null,
            'status_novo' => StatusExameEnum::SOLICITADO,
            'alterado_por' => Usuario::factory(),
        ];
    }
}
