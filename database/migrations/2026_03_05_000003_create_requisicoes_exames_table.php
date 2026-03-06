<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requisicoes_exames', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
            $table->foreignId('exame_id')->constrained('exames')->cascadeOnDelete();
            $table->foreignId('solicitado_por')->constrained('usuarios')->cascadeOnDelete();

            $table->string('nivel_urgencia');
            $table->integer('prioridade_calculada')->default(0);
            $table->string('status');

            $table->timestamp('solicitado_em');
            $table->timestamp('coletado_em')->nullable();
            $table->timestamp('finalizado_em')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requisicoes_exames');
    }
};
