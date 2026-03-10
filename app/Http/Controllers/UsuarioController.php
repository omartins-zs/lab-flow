<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Usuarios\Enums\PerfilUsuarioEnum;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    /**
     * Listar os usuários da clínica.
     */
    public function index(): View
    {
        $usuarios = Usuario::orderBy('nome')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Cadastrar membro da equipe.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:usuarios'],
            'senha' => ['required', 'string', 'min:8'],
            'perfil' => ['required', Rule::enum(PerfilUsuarioEnum::class)],
        ]);
        
        // Hashing the password manual mapping although the model casts it to hashed automatically in L11+
        // But doing it explicitly ensures clarity
        $validated['senha'] = Hash::make($validated['senha']);

        Usuario::create($validated);

        return redirect()->route('usuarios.index')
            ->with('success', 'Membro adicionado à equipe com sucesso!');
    }
}
