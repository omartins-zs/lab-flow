<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('perfil.index', compact('user'));
    }

    public function update(Request $request)
    {
        // Apenas uma simulação de sucesso no frontend via sweetalert nas views de demonstração
        return back()->with('success', 'Perfil atualizado com sucesso!');
    }
}
