<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Exames\Enums\NivelUrgenciaEnum;
use App\Domain\Exames\Models\Exame;
use App\Domain\Exames\Models\RequisicaoExame;
use App\Domain\Pacientes\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RequisicaoExameController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $pacientes = Paciente::orderBy('nome')->get(['id', 'nome', 'documento']);
        $exames = Exame::orderBy('nome')->get(['id', 'nome', 'tipo']);
        $niveisUrgencia = NivelUrgenciaEnum::cases();

        return view('requisicoes.create', compact('pacientes', 'exames', 'niveisUrgencia'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'paciente_id' => ['required', 'exists:pacientes,id'],
            'exame_id' => ['required', 'exists:exames,id'],
            'nivel_urgencia' => ['required', 'string'],
        ]);

        // Mocking Requesting User (As we assume auth is setup but might not have live user in dev)
        $validated['solicitado_por'] = 1; // ID do Admin
        $validated['status'] = \App\Domain\Exames\Enums\StatusExameEnum::SOLICITADO;

        $requisicao = RequisicaoExame::create($validated);

        return redirect()->route('requisicoes.show', $requisicao->id)->with('success', 'Requisição criada com sucesso! O Motor de prioridade já avaliou a fila.');
    }

    /**
     * Display the specified resource & FilePond Upload logic.
     */
    public function show(RequisicaoExame $requisicao)
    {
        $requisicao->load(['paciente', 'exame', 'solicitante', 'historicos']);

        return view('requisicoes.show', compact('requisicao'));
    }

    /**
     * Upload File (Laudo via FilePond)
     */
    public function uploadLaudo(Request $request, RequisicaoExame $requisicao)
    {
        $request->validate([
            'laudo' => 'required|file|mimes:pdf,jpg,png|max:5120', // Max 5MB
        ]);

        // Spatie Media Library
        $requisicao->addMediaFromRequest('laudo')->toMediaCollection('laudos');

        return response()->json(['message' => 'Laudo anexado com sucesso.']);
    }
}
