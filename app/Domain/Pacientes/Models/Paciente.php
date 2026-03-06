<?php

declare(strict_types=1);

namespace App\Domain\Pacientes\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'data_nascimento',
        'documento',
        'telefone',
        'email',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
        ];
    }
}
