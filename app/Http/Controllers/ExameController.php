<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Exames\Models\Exame;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExameController extends Controller
{
    /**
     * Listar os tipos de exame.
     */
    public function index(): View
    {
        $exames = Exame::orderBy('nome')->get();

        return view('exames.index', compact('exames'));
    }

    /**
     * Salvar um novo tipo de exame no sistema.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'tipo' => ['required', 'string', \Illuminate\Validation\Rule::enum(\App\Domain\Exames\Enums\TipoExameEnum::class)],
            'prioridade_base' => ['required', 'integer', 'min:1', 'max:100'],
            'horas_maximas_processamento' => ['required', 'integer', 'min:1'],
        ]);

        Exame::create($validated);

        return redirect()->route('exames.index')
            ->with('success', 'Tipo de Exame adicionado com sucesso!');
    }
}
