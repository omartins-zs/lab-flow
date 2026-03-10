<?php

declare(strict_types=1);

namespace App\Http\Controllers;

class ConfiguracaoController extends Controller
{
    public function index()
    {
        return view('configuracoes.index');
    }

    public function update()
    {
        return back()->with('success', 'Configurações salvas com sucesso!');
    }
}
