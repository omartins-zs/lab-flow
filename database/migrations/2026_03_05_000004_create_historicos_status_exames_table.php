<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historicos_status_exames', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requisicao_exame_id')->constrained('requisicoes_exames')->cascadeOnDelete();
            $table->string('status_anterior')->nullable();
            $table->string('status_novo');
            $table->foreignId('alterado_por')->constrained('usuarios');
            $table->timestamp('criado_em')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historicos_status_exames');
    }
};
