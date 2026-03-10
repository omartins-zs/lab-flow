<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Exames\Models\Exame;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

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
            'descricao' => ['nullable', 'string'],
            'prioridade' => ['required', 'integer', 'min:1', 'max:100'],
            'sla_horas' => ['required', 'integer', 'min:1'],
        ]);

        Exame::create($validated);

        return redirect()->route('exames.index')
            ->with('success', 'Tipo de Exame adicionado com sucesso!');
    }
}
