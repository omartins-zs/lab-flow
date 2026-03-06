<?php

declare(strict_types=1);

namespace App\Domain\Exames\Models;

use App\Domain\Exames\Enums\NivelUrgenciaEnum;
use App\Domain\Exames\Enums\StatusExameEnum;
use App\Domain\Pacientes\Models\Paciente;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RequisicaoExame extends Model
{
    use HasFactory;

    protected $table = 'requisicoes_exames';

    protected $fillable = [
        'paciente_id',
        'exame_id',
        'solicitado_por',
        'nivel_urgencia',
        'prioridade_calculada',
        'status',
        'solicitado_em',
        'coletado_em',
        'finalizado_em',
    ];

    protected function casts(): array
    {
        return [
            'nivel_urgencia' => NivelUrgenciaEnum::class,
            'status' => StatusExameEnum::class,
            'prioridade_calculada' => 'integer',
            'solicitado_em' => 'datetime',
            'coletado_em' => 'datetime',
            'finalizado_em' => 'datetime',
        ];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function exame(): BelongsTo
    {
        return $this->belongsTo(Exame::class);
    }

    public function solicitante(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'solicitado_por');
    }

    public function historicosStatus(): HasMany
    {
        return $this->hasMany(HistoricoStatusExame::class, 'requisicao_exame_id');
    }
}
