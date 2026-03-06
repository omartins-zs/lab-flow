<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domain\Exames\Enums\NivelUrgenciaEnum;
use App\Domain\Exames\Enums\StatusExameEnum;
use App\Domain\Exames\Models\Exame;
use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Pacientes\Models\Paciente;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class RequisicaoExameFactory extends Factory
{
    protected $model = RequisicaoExame::class;

    public function definition(): array
    {
        return [
            'paciente_id' => Paciente::factory(),
            'exame_id' => Exame::factory(),
            'solicitado_por' => Usuario::factory(),
            'nivel_urgencia' => fake()->randomElement(NivelUrgenciaEnum::cases()),
            'prioridade_calculada' => 0,
            'status' => fake()->randomElement(StatusExameEnum::cases()),
            'solicitado_em' => fake()->dateTimeBetween('-1 week', 'now'),
            'coletado_em' => null,
            'finalizado_em' => null,
        ];
    }
}
