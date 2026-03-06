<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Usuarios\Enums\PerfilUsuarioEnum;
use App\Models\Usuario;

class RequisicaoExamePolicy
{
    /**
     * Todos os administradores sempre podem fazer tudo (Bypass global).
     */
    public function before(Usuario $user): ?bool
    {
        if ($user->perfil === PerfilUsuarioEnum::ADMIN) {
            return true;
        }

        return null;
    }

    /**
     * Todos podem ver as requisições, afinal é o sistema de Painel Central.
     */
    public function viewAny(Usuario $user): bool
    {
        return true;
    }

    /**
     * Todos podem ver os detalhes.
     */
    public function view(Usuario $user, RequisicaoExame $requisicaoExame): bool
    {
        return true;
    }

    /**
     * Medicos e Recepcionistas podem criar solicitações.
     */
    public function create(Usuario $user): bool
    {
        return in_array($user->perfil, [
            PerfilUsuarioEnum::MEDICO,
            PerfilUsuarioEnum::RECEPCIONISTA,
        ], true);
    }

    /**
     * Apenas o medico que solicitou ou alguem da recepcao pode alterar a request caso não tenha sido coletada ainda.
     */
    public function update(Usuario $user, RequisicaoExame $requisicaoExame): bool
    {
        if ($requisicaoExame->coletado_em) {
            return false; // Não editável depois de coletada
        }

        return $user->perfil === PerfilUsuarioEnum::RECEPCIONISTA ||
               ($user->perfil === PerfilUsuarioEnum::MEDICO && $requisicaoExame->solicitado_por === $user->id);
    }

    /**
     * Apenas Admin pode deletar
     */
    public function delete(Usuario $user, RequisicaoExame $requisicaoExame): bool
    {
        return false;
    }
}
