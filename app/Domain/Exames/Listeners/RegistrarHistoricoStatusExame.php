<?php

declare(strict_types=1);

namespace App\Domain\Exames\Listeners;

use App\Domain\Exames\Events\StatusExameAlterado;
use App\Domain\Exames\Models\HistoricoStatusExame;

class RegistrarHistoricoStatusExame
{
    /**
     * Roda síncrono para garantir o log na mesma request.
     */
    public function handle(StatusExameAlterado $event): void
    {
        HistoricoStatusExame::create([
            'requisicao_exame_id' => $event->requisicao->id,
            'status_anterior' => $event->statusAnterior?->value,
            'status_novo' => $event->statusNovo->value,
            'alterado_por' => $event->usuarioId,
        ]);
    }
}
