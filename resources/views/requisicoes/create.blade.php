@extends('layouts.app')

@section('title', 'Nova Requisição')
@section('subtitle', 'Solicitação de exames para a fila de processamento.')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-6">
        <form action="{{ route('requisicoes.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <!-- Seção: Paciente (Com TomSelect) -->
                <div>
                    <label for="paciente_id" class="block text-sm font-medium mb-2 dark:text-white">Selecionar Paciente</label>
                    <select id="paciente_id" name="paciente_id" autocomplete="off" placeholder="Busque pelo nome ou CPF do paciente..." required>
                        <option value="">Selecione um paciente...</option>
                        @foreach($pacientes as $paciente)
                            <option value="{{ $paciente->id }}">{{ $paciente->nome }} (Doc: {{ $paciente->documento }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Seção: Exames & Urgência -->
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label for="exame_id" class="block text-sm font-medium mb-2 dark:text-white">Exame Solicitado</label>
                        <select id="exame_id" name="exame_id" autocomplete="off" placeholder="Selecione o Exame..." required>
                            <option value="">Selecione um exame...</option>
                            @foreach($exames as $exame)
                                <option value="{{ $exame->id }}">{{ $exame->nome }} [{{ $exame->tipo->value }}]</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="nivel_urgencia" class="block text-sm font-medium mb-2 dark:text-white">Nível de Urgência (SLA)</label>
                        <select id="nivel_urgencia" name="nivel_urgencia" class="py-2.5 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400" required>
                            <option value="">Selecione o nível de prioridade (Médico)</option>
                            @foreach($niveisUrgencia as $nivel)
                                <option value="{{ $nivel->value }}">{{ ucfirst($nivel->value) }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-2">O nível de urgência será avaliado pelo <strong>Motor de Prioridade</strong>.</p>
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-x-2 border-t border-gray-200 dark:border-gray-800">
                    <a href="/" class="py-2.5 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-transparent dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                        Cancelar
                    </a>
                    <button type="submit" class="py-2.5 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none">
                        <x-heroicon-s-beaker class="shrink-0 size-4" />
                        Gerar Requisição
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Estilos necessários para o TomSelect v2 (Tailwind preset) -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Inicializa o Autocomplete de Paciente via TomSelect
        if (document.getElementById('paciente_id')) {
            new window.TomSelect('#paciente_id', {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                placeholder: 'Busque pelo nome ou CPF...',
            });
        }
        
        // Inicializa o Autocomplete de Exame via TomSelect
        if (document.getElementById('exame_id')) {
            new window.TomSelect('#exame_id', {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                placeholder: 'Buscar lista do SUS/Convenio...',
            });
        }
    });
</script>
@endsection
