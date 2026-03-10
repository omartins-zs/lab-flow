@extends('layouts.app')

@section('title', 'Perfil do Paciente')

@section('actions')
    <a href="{{ route('pacientes.index') }}" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
        <x-heroicon-o-arrow-left class="shrink-0 size-4" />
        Voltar para a Lista
    </a>
@endsection

@section('content')
<main class="w-full relative px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
    <div class="sm:flex sm:items-center sm:justify-between px-2 mb-8 mt-2">
        <div class="flex items-center gap-x-4">
            <span class="inline-flex justify-center items-center size-16 rounded-full bg-primary-100 text-primary-800 dark:bg-primary-900/30 dark:text-primary-500 font-bold text-2xl shadow-sm">
                {{ substr($paciente->nome, 0, 1) }}
            </span>
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                    {{ $paciente->nome }}
                </h1>
                <p class="mt-2 text-sm text-gray-500 dark:text-neutral-400">ID do Paciente: #{{ str_pad($paciente->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0">
            <button type="button" onclick="window.Swal.fire({icon: 'info', title: 'Ação Restrita', text: 'Opção de Nova Requisição Direta está em desenvolvimento.', background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff', color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#1f2937'})" class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none">
                <x-heroicon-o-document-plus class="shrink-0 size-4" />
                Nova Requisição
            </button>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Detalhes Card -->
        <div class="lg:col-span-1 flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-800 dark:border-gray-700 h-fit">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-200">
                    Dados Pessoais
                </h2>
            </div>
            <dl class="p-6 space-y-4">
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase dark:text-neutral-500">Documento (CPF/RG)</dt>
                    <dd class="mt-1 font-medium text-gray-800 dark:text-neutral-200">{{ $paciente->documento }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase dark:text-neutral-500">Data de Nascimento</dt>
                    <dd class="mt-1 font-medium text-gray-800 dark:text-neutral-200">
                        {{ \Carbon\Carbon::parse($paciente->data_nascimento)->format('d/m/Y') }} 
                        <span class="text-gray-500 font-normal">({{ \Carbon\Carbon::parse($paciente->data_nascimento)->age }} anos)</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase dark:text-neutral-500">Telefone</dt>
                    <dd class="mt-1 font-medium text-gray-800 dark:text-neutral-200">{{ $paciente->telefone ?? 'Não informado' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase dark:text-neutral-500">E-mail</dt>
                    <dd class="mt-1 font-medium text-gray-800 dark:text-neutral-200">{{ $paciente->email ?? 'Não informado' }}</dd>
                </div>
                <hr class="border-gray-200 dark:border-gray-700 my-4">
                <div>
                    <dt class="text-xs font-semibold text-gray-500 uppercase dark:text-neutral-500">Cadastrado em</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-800 dark:text-neutral-200">{{ $paciente->created_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        <!-- Histórico e Relatórios -->
        <div class="lg:col-span-2 space-y-6">
            <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-800 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-200 flex items-center gap-2">
                        <x-heroicon-o-clipboard-document-list class="size-5" />
                        Histórico de Exames Cadastrados
                    </h2>
                </div>
                <!-- Simulando Dados Históricos (pois requisições não tem relação no escopo MVP 1) -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800/50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase">Data/Hora</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase">Médico Solicitante</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase">Status Geral</th>
                                <th scope="col" class="px-6 py-3 text-end text-xs font-semibold text-gray-500 uppercase">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @if(false) 
                                <!-- No futuro será forelse dos históricos aqui -->
                            @endif
                            <!-- Placeholder View -->
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center">
                                    <x-heroicon-o-document-magnifying-glass class="mx-auto size-12 text-gray-400 dark:text-neutral-600 mb-3" />
                                    <p class="text-sm font-medium text-gray-800 dark:text-neutral-200">Nenhuma requisição de exame no histórico</p>
                                    <p class="text-xs text-gray-500 dark:text-neutral-500 mt-1">Quando houver coletas e resultados gerados, eles aparecerão aqui.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="flex flex-col bg-primary-50 border border-primary-200 shadow-sm rounded-xl p-4 md:p-5 dark:bg-primary-900/10 dark:border-primary-900 dark:text-primary-500">
                <div class="flex items-center gap-x-3">
                    <div class="shrink-0">
                        <x-heroicon-o-information-circle class="size-6 text-primary-600 dark:text-primary-500" />
                    </div>
                    <h3 class="font-semibold text-primary-800 dark:text-primary-400">
                        Módulos da Fase 3: Laudos e Evoluções
                    </h3>
                </div>
                <p class="mt-2 text-sm text-primary-800 dark:text-primary-400">
                    O acompanhamento detalhado de curvas evolutivas (Glicemia, Colesterol, Etc) em gráficos será disponibilizado assim que o módulo de análise de séries temporais da Fase 3 for ativado para este paciente.
                </p>
            </div>
        </div>
    </div>
</main>
@endsection
