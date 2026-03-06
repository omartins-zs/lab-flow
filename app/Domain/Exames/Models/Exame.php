<?php

declare(strict_types=1);

namespace App\Domain\Exames\Models;

use App\Domain\Exames\Enums\TipoExameEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exame extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'tipo',
        'prioridade_base',
        'horas_maximas_processamento',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => TipoExameEnum::class,
            'prioridade_base' => 'integer',
            'horas_maximas_processamento' => 'integer',
        ];
    }
}
