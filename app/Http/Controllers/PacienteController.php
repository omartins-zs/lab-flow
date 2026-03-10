<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Pacientes\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // Trazendo todos os pacientes para compor a tabela list.js
        // Num cenário de produção gigante poderíamos usar DataTables ou paginação do lado do servidor (Server-side)
        // Como o LabFlow é focado em UI rápida e responsiva (List.js), vamos trazer os recentes
        $pacientes = Paciente::orderBy('created_at', 'desc')->get();

        return view('pacientes.index', compact('pacientes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'data_nascimento' => ['required', 'date', 'before:today'],
            'documento' => ['required', 'string', 'max:20', 'unique:pacientes,documento'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', 'unique:pacientes,email'],
        ]);

        Paciente::create($validated);

        // Dispara um sweetalert via flash session (será interceptado globalmente depois)
        return redirect()->route('pacientes.index')->with('success', 'Paciente cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Paciente $paciente): View
    {
        return view('pacientes.show', compact('paciente'));
    }
}
