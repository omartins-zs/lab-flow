<?php

declare(strict_types=1);

namespace App\Domain\Exames\Models;

use App\Domain\Exames\Enums\StatusExameEnum;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoricoStatusExame extends Model
{
    use HasFactory;

    protected $table = 'historicos_status_exames';

    const CREATED_AT = 'criado_em';

    const UPDATED_AT = null;

    protected $fillable = [
        'requisicao_exame_id',
        'status_anterior',
        'status_novo',
        'alterado_por',
    ];

    protected function casts(): array
    {
        return [
            'status_anterior' => StatusExameEnum::class,
            'status_novo' => StatusExameEnum::class,
        ];
    }

    public function requisicaoExame(): BelongsTo
    {
        return $this->belongsTo(RequisicaoExame::class, 'requisicao_exame_id');
    }

    public function responsavelAlteracao(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'alterado_por');
    }
}
