@extends('layouts.app')

@section('title', 'Tipos de Exame')
@section('subtitle', 'Catálogo de exames laboratoriais, prioridades de triagem e prazos (SLA).')

@section('actions')
    <!-- Botão de Trigger do Modal Preline -->
    <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none" aria-haspopup="dialog" aria-expanded="false" aria-controls="modal-create-exame" data-hs-overlay="#modal-create-exame">
        <x-heroicon-o-plus class="shrink-0 size-4" />
        Novo Exame
    </button>
@endsection

@section('content')

<!-- Wrapper List.js -->
<div id="exames-list" class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800">
    <!-- Header com Busca (List.js Input) -->
    <div class="p-4 md:p-5 border-b border-gray-200 dark:border-gray-800 flex flex-col sm:flex-row justify-between items-center gap-4">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-200">
            Catálogo de Exames
        </h2>
        <div class="relative w-full sm:w-80">
            <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-3.5">
                <x-heroicon-o-magnifying-glass class="shrink-0 size-4 text-gray-400 dark:text-neutral-500" />
            </div>
            <input class="search py-2 px-3 ps-10 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" type="text" placeholder="Buscar por nome ou prioridade...">
        </div>
    </div>
    
    <!-- Tabela -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
                <tr>
                    <th scope="col" class="sort px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:text-primary-600 dark:hover:text-primary-500 transition-colors" data-sort="nome">Nomenclatura <x-heroicon-o-arrows-up-down class="inline-block size-3 ms-1" /></th>
                    <th scope="col" class="sort px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:text-primary-600 dark:hover:text-primary-500 transition-colors" data-sort="descricao">Descrição / Detalhes</th>
                    <th scope="col" class="sort px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:text-primary-600 dark:hover:text-primary-500 transition-colors" data-sort="prioridade">Peso de Prioridade <x-heroicon-o-arrows-up-down class="inline-block size-3 ms-1" /></th>
                    <th scope="col" class="sort px-6 py-3 text-start text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:text-primary-600 dark:hover:text-primary-500 transition-colors" data-sort="sla">SLA (Horas) <x-heroicon-o-arrows-up-down class="inline-block size-3 ms-1" /></th>
                    <th scope="col" class="px-6 py-3 text-end text-xs font-semibold text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="list divide-y divide-gray-200 dark:divide-gray-800">
                @forelse($exames as $exame)
                    <tr>
                        <td class="nome px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">
                            {{ $exame->nome }}
                        </td>
                        <td class="descricao px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-neutral-500">
                            {{ $exame->tipo->value ?? '-' }}
                        </td>
                        <td class="prioridade px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                            <span class="inline-flex items-center gap-x-1.5 py-1 px-2 rounded-md text-xs font-medium 
                                {{ $exame->prioridade_base >= 25 ? 'bg-red-100 text-red-800 dark:bg-red-800/30 dark:text-red-500' : 'bg-blue-100 text-blue-800 dark:bg-blue-800/30 dark:text-blue-500' }}">
                                Peso: +{{ $exame->prioridade_base }}
                            </span>
                        </td>
                        <td class="sla px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                            {{ $exame->horas_maximas_processamento }}h úteis
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                            <span class="inline-flex items-center gap-x-1 py-1 px-2 rounded-full border border-teal-500 text-teal-500 text-xs">
                                <x-heroicon-s-check-circle class="size-3" /> Atualizado
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center">
                            <x-heroicon-o-beaker class="mx-auto size-10 text-gray-400 dark:text-neutral-600 mb-2" />
                            <p class="text-sm font-medium text-gray-800 dark:text-neutral-200">Nenhum Exame cadastrado</p>
                            <p class="text-xs text-gray-500 dark:text-neutral-500">Crie a matriz de exames primeiro clicando acima.</p>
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

<!-- Modal Preline UI - Novo Exame -->
<div id="modal-create-exame" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none" role="dialog" tabindex="-1" aria-labelledby="modal-create-exame-label">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl pointer-events-auto dark:bg-gray-900 dark:border-gray-800 dark:shadow-neutral-700/70">
            <div class="flex justify-between items-center py-3 px-4 border-b border-gray-200 dark:border-gray-800">
                <h3 id="modal-create-exame-label" class="font-bold text-gray-800 dark:text-white">
                    Cadastrar Novo Tipo de Exame
                </h3>
                <button type="button" class="size-8 inline-flex justify-center items-center gap-x-2 rounded-full border border-transparent bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:bg-gray-200 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-400 dark:focus:bg-neutral-700" aria-label="Close" data-hs-overlay="#modal-create-exame">
                    <span class="sr-only">Fechar</span>
                    <x-heroicon-o-x-mark class="shrink-0 size-4" />
                </button>
            </div>
            
            <form action="{{ route('exames.store') }}" method="POST">
                @csrf
                <div class="p-4 overflow-y-auto">
                    <div class="space-y-4">
                        <!-- Nome -->
                        <div>
                            <label for="nome" class="block text-sm font-medium mb-2 dark:text-white">Nomenclatura Técnica</label>
                            <input type="text" id="nome" name="nome" class="py-2.5 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-neutral-700 dark:text-neutral-400" placeholder="Ex: Hemograma Completo" required>
                        </div>
                        
                        <!-- Colunas Duplas -->
                        <div class="grid sm:grid-cols-2 gap-4">
                            <!-- Prioridade -->
                            <div>
                                <label for="prioridade_base" class="block text-sm font-medium mb-2 dark:text-white">Peso de Prioridade</label>
                                <input type="number" id="prioridade_base" name="prioridade_base" min="1" max="100" class="py-2.5 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-neutral-700 dark:text-neutral-400" placeholder="1 a 100" required>
                                <p class="text-xs text-gray-500 mt-1">Quanto maior, mais crítica será a triagem.</p>
                            </div>

                            <!-- SLA -->
                            <div>
                                <label for="horas_maximas_processamento" class="block text-sm font-medium mb-2 dark:text-white">SLA/Prazo (Horas Úteis)</label>
                                <input type="number" id="horas_maximas_processamento" name="horas_maximas_processamento" min="1" class="py-2.5 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-neutral-700 dark:text-neutral-400" placeholder="Ex: 24" required>
                            </div>
                        </div>

                        <!-- Tipo Enum -->
                        <div>
                            <label for="tipo" class="block text-sm font-medium mb-2 dark:text-white">Categoria / Tipo Físico</label>
                            <select id="tipo" name="tipo" class="py-2.5 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-neutral-700 dark:text-neutral-400" required>
                                <option value="" selected disabled>Selecione um tipo...</option>
                                @foreach(\App\Domain\Exames\Enums\TipoExameEnum::cases() as $tipoEnum)
                                    <option value="{{ $tipoEnum->value }}">{{ $tipoEnum->value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-gray-200 dark:border-gray-800">
                    <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-transparent dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800" data-hs-overlay="#modal-create-exame">
                        Cancelar
                    </button>
                    <button type="submit" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none">
                        Salvar Exame
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Inicialização List.js -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if(document.getElementById('exames-list')) {
            var options = {
                valueNames: [ 'nome', 'descricao', 'prioridade', 'sla' ],
                page: 8,
                pagination: {
                    innerWindow: 1,
                    left: 0,
                    right: 0,
                    paginationClass: "pagination",
                }
            };
            var examesList = new window.List('exames-list', options);
        }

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
