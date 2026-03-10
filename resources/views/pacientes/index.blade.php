@extends('layouts.app')

@section('title', 'Pacientes')
@section('subtitle', 'Gestão de cadastro e acompanhamento de pacientes da clínica.')

@section('actions')
    <!-- Botão de Trigger do Modal Preline -->
    <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="modal-create-paciente" data-hs-overlay="#modal-create-paciente">
        <x-heroicon-o-plus class="shrink-0 size-4" />
        Novo Paciente
    </button>
@endsection

@section('content')

<!-- Wrapper List.js -->
<div id="pacientes-list" class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800">
    <!-- Header com Busca (List.js Input) -->
    <div class="p-4 md:p-5 border-b border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row justify-between items-center gap-4">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-200">
            Listagem Ativa
        </h2>
        <div class="relative w-full sm:w-80">
            <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-3.5">
                <x-heroicon-o-magnifying-glass class="shrink-0 size-4 text-gray-400 dark:text-neutral-500" />
            </div>
            <!-- Classe 'search' é reconhecida pelo List.js automaticamente -->
            <input class="search py-2 px-3 ps-10 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" type="text" placeholder="Buscar por nome, documento ou email...">
        </div>
    </div>
    
    <!-- Tabela -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
                <tr>
                    <!-- Classes .sort para usar funcionalidade de ordenação do List.js -->
                    <th scope="col" class="sort px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:text-primary-600 dark:hover:text-primary-500 transition-colors" data-sort="nome">Paciente <x-heroicon-o-arrows-up-down class="inline-block size-3 ms-1" /></th>
                    <th scope="col" class="sort px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:text-primary-600 dark:hover:text-primary-500 transition-colors" data-sort="documento">Documento <x-heroicon-o-arrows-up-down class="inline-block size-3 ms-1" /></th>
                    <th scope="col" class="sort px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:text-primary-600 dark:hover:text-primary-500 transition-colors" data-sort="data_nascimento">Nascimento <x-heroicon-o-arrows-up-down class="inline-block size-3 ms-1" /></th>
                    <th scope="col" class="sort px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:text-primary-600 dark:hover:text-primary-500 transition-colors" data-sort="telefone">Contato <x-heroicon-o-arrows-up-down class="inline-block size-3 ms-1" /></th>
                    <th scope="col" class="px-6 py-3 text-end text-xs font-semibold text-gray-500 uppercase">Ações</th>
                </tr>
            </thead>
            <!-- Classe 'list' obrigatória para o List.js mapear os itens do DOM -->
            <tbody class="list divide-y divide-gray-200 dark:divide-gray-800">
                @forelse($pacientes as $paciente)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-x-3">
                                <span class="inline-flex justify-center items-center size-[38px] rounded-full bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-neutral-200 font-semibold text-sm">
                                    {{ substr($paciente->nome, 0, 1) }}
                                </span>
                                <div>
                                    <p class="nome text-sm font-medium text-gray-800 dark:text-neutral-200">{{ $paciente->nome }}</p>
                                    <p class="email text-xs text-gray-500 dark:text-neutral-500">{{ $paciente->email ?? 'Sem email' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="documento px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                            {{ $paciente->documento }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                            <span class="data_nascimento">{{ \Carbon\Carbon::parse($paciente->data_nascimento)->format('d/m/Y') }}</span>
                            <span class="text-xs text-gray-500 block">({{ \Carbon\Carbon::parse($paciente->data_nascimento)->age }} anos)</span>
                        </td>
                        <td class="telefone px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                            {{ $paciente->telefone ?? '--' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                            <a href="{{ route('pacientes.show', $paciente->id) }}" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-primary-600 hover:text-primary-800 focus:outline-none focus:text-primary-800 disabled:opacity-50 disabled:pointer-events-none dark:text-primary-500 dark:hover:text-primary-400 dark:focus:text-primary-400">
                                <x-heroicon-o-eye class="size-4" /> Ver
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center">
                            <x-heroicon-o-users class="mx-auto size-10 text-gray-400 dark:text-neutral-600 mb-2" />
                            <p class="text-sm font-medium text-gray-800 dark:text-neutral-200">Nenhum paciente cadastrado</p>
                            <p class="text-xs text-gray-500 dark:text-neutral-500">Adicione um novo clicando no botão acima.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginação List.js -->
    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800 flex justify-end">
        <ul class="pagination flex items-center gap-x-1.5 list-none m-0 p-0 [&>li>a]:py-2 [&>li>a]:px-3 [&>li>a]:inline-flex [&>li>a]:items-center [&>li>a]:text-sm [&>li>a]:rounded-lg [&>li>a]:border [&>li>a]:border-transparent [&>li>a]:text-gray-800 [&>li>a]:hover:bg-gray-100 [&>li.active>a]:bg-gray-200 [&>li.active>a]:font-medium dark:[&>li>a]:text-white dark:[&>li>a]:hover:bg-gray-800 dark:[&>li.active>a]:bg-gray-700"></ul>
    </div>
</div>

<!-- Modal Preline UI - Novo Paciente -->
<div id="modal-create-paciente" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="modal-create-paciente-label">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl pointer-events-auto dark:bg-gray-900 dark:border-gray-800 dark:shadow-neutral-700/70">
            <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-gray-800">
                <h3 id="modal-create-paciente-label" class="font-bold text-gray-800 dark:text-white">
                    Cadastrar Novo Paciente
                </h3>
                <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-400 dark:focus:bg-neutral-700" aria-label="Close" data-hs-overlay="#modal-create-paciente">
                    <span class="sr-only">Fechar</span>
                    <x-heroicon-o-x-mark class="shrink-0 size-4" />
                </button>
            </div>
            
            <form action="{{ route('pacientes.store') }}" method="POST">
                @csrf
                <div class="p-4 overflow-y-auto">
                    <div class="space-y-4">
                        <!-- Nome Completo -->
                        <div>
                            <label for="nome" class="block text-sm font-medium mb-2 dark:text-white">Nome Completo</label>
                            <input type="text" id="nome" name="nome" class="py-2.5 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-neutral-700 dark:text-neutral-400" placeholder="Ex: Maria Carolina" required>
                        </div>
                        
                        <!-- Colunas Duplas -->
                        <div class="grid sm:grid-cols-2 gap-4">
                            <!-- Documento / CPF -->
                            <div>
                                <label for="documento" class="block text-sm font-medium mb-2 dark:text-white">Documento (CPF/RG)</label>
                                <input type="text" id="documento" name="documento" class="py-2.5 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-neutral-700 dark:text-neutral-400" required>
                            </div>

                            <!-- Data de Nasc. -->
                            <div>
                                <label for="data_nascimento" class="block text-sm font-medium mb-2 dark:text-white">Data de Nascimento</label>
                                <input type="date" id="data_nascimento" name="data_nascimento" class="py-2.5 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-neutral-700 dark:text-neutral-400" required>
                            </div>
                        </div>

                        <!-- Colunas Duplas -->
                        <div class="grid sm:grid-cols-2 gap-4">
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium mb-2 dark:text-white">E-mail (Opcional)</label>
                                <input type="email" id="email" name="email" class="py-2.5 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-neutral-700 dark:text-neutral-400">
                            </div>

                            <!-- Telef. -->
                            <div>
                                <label for="telefone" class="block text-sm font-medium mb-2 dark:text-white">Telefone Celular</label>
                                <input type="text" id="telefone" name="telefone" class="py-2.5 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-neutral-700 dark:text-neutral-400" placeholder="(11) 90000-0000">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-gray-800">
                    <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-transparent dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800" data-hs-overlay="#modal-create-paciente">
                        Cancelar
                    </button>
                    <button type="submit" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none">
                        Salvar Paciente
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Inicialização List.js -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if(document.getElementById('pacientes-list')) {
            var options = {
                // Classes que queremos extrair das lógicas (thead data-sort= e td class=)
                valueNames: [ 'nome', 'documento', 'data_nascimento', 'telefone', 'email' ],
                page: 8, // Exibir 8 por página
                pagination: {
                    innerWindow: 1,
                    left: 0,
                    right: 0,
                    paginationClass: "pagination",
                    // Adaptação dos Botões de Paginação pra injetar estilos do Tailwind se desejado
                }
            };

            // Boilerplate instanciado na window configurada pelo app.js (TALL/Vite)
            var pacientesList = new window.List('pacientes-list', options);
        }

        // Intercept de Sessão Flash para SweetAlert2 nativo estilo Apple/Notion
        @if(session('success'))
            window.Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session("success") }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
                color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#1f2937',
            });
        @endif
    });
</script>
@endsection
