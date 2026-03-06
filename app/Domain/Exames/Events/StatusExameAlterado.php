<?php

declare(strict_types=1);

namespace App\Domain\Exames\Events;

use App\Domain\Exames\Enums\StatusExameEnum;
use App\Domain\Exames\Models\RequisicaoExame;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StatusExameAlterado
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public readonly RequisicaoExame $requisicao,
        public readonly ?StatusExameEnum $statusAnterior,
        public readonly StatusExameEnum $statusNovo,
        public readonly int $usuarioId
    ) {}
}
