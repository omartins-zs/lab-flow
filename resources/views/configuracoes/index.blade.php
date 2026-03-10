@extends('layouts.app')

@section('title', 'Configurações')

@section('content')
<main class="w-full relative px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
    <div class="sm:flex sm:items-center sm:justify-between px-2 mb-8 mt-2">
        <div class="mb-4 sm:mb-0">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">Configurações do Sistema</h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-neutral-400">Personalize sua experiência no LabFlow e parâmetros globais do aplicativo.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 mb-6 dark:bg-green-800/10 dark:border-green-900 dark:text-green-500" role="alert" tabindex="-1">
            <div class="flex">
                <div class="shrink-0">
                    <x-heroicon-o-check-circle class="size-5 shrink-0 mt-0.5" />
                </div>
                <div class="ms-3">
                    <h3 class="text-sm font-medium">{{ session('success') }}</h3>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        
        <!-- Sidebar Navigation Settings -->
        <div class="md:col-span-1">
            <nav class="flex flex-col space-y-2 dark:text-white">
                <a href="#" class="flex items-center gap-2 py-2 px-3 rounded-lg text-sm bg-gray-100 text-primary-600 font-medium dark:bg-gray-800 dark:text-primary-500" aria-current="page">
                    <x-heroicon-o-paint-brush class="size-4" />
                    Aparência
                </a>
                <a href="#" onclick="Swal.fire('Gestão de Laboratório', 'Permissões avançadas apenas disponíveis para perfis de TI.', 'warning')" class="flex items-center gap-2 py-2 px-3 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-neutral-400 dark:hover:bg-gray-800 dark:hover:text-neutral-300">
                    <x-heroicon-o-building-office class="size-4" />
                    Unidade Matriz
                </a>
                <a href="#" onclick="Swal.fire('Integrações API', 'Em desenvolvimento pela equipe de Engenharia LabFlow.', 'info')" class="flex items-center gap-2 py-2 px-3 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-neutral-400 dark:hover:bg-gray-800 dark:hover:text-neutral-300">
                    <x-heroicon-o-server-stack class="size-4" />
                    Integrações
                </a>
            </nav>
        </div>
        
        <!-- Main Form Column Settings -->
        <div class="md:col-span-3">
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm dark:bg-gray-800 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-200">
                        Painel de Aparência e Acessibilidade
                    </h2>
                </div>

                <div class="p-6">
                    <form action="{{ route('configuracoes.update') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 dark:text-white">Tema do Aplicativo</label>
                            <div class="grid grid-cols-2 gap-4">
                                <label for="theme-light" class="flex p-3 block w-full bg-white border border-gray-200 rounded-xl text-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-800 dark:border-gray-700 dark:text-neutral-400">
                                    <input type="radio" name="theme-preference" class="shrink-0 mt-0.5 border-gray-300 rounded-full text-primary-600 focus:ring-primary-500 dark:bg-gray-800 dark:border-neutral-700 checked:bg-primary-500 checked:border-primary-500 dark:checked:bg-primary-500 dark:checked:border-primary-500" id="theme-light">
                                    <span class="text-sm text-gray-800 ms-3 dark:text-neutral-400">Claro Escuro (Dark Mode Controlado pelo Sol/Lua)</span>
                                </label>
                            </div>
                            <p class="text-sm mt-3 text-gray-500 dark:text-neutral-500">A ativação do Dark Mode ou do Light Mode é feita pelo atalho do Sol/Lua no Header global do sistema.</p>
                        </div>

                        <hr class="my-6 border-gray-200 dark:border-gray-700">

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2 dark:text-white">Notificações Sonoras</label>
                            
                            <div class="flex items-center">
                                <input type="checkbox" id="notification_sound" name="notification_sound" class="relative w-[3.25rem] h-7 p-px bg-gray-100 border-transparent text-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:ring-primary-600 disabled:opacity-50 disabled:pointer-events-none checked:bg-none checked:text-primary-600 checked:border-primary-600 focus:checked:border-primary-600 dark:bg-gray-800 dark:border-gray-700 dark:checked:bg-primary-500 dark:checked:border-primary-500 dark:focus:ring-offset-gray-600
                                before:inline-block before:size-6 before:bg-white checked:before:bg-blue-200 before:translate-x-0 checked:before:translate-x-full before:rounded-full before:shadow before:transform before:ring-0 before:transition before:ease-in-out before:duration-200 dark:before:bg-gray-400 dark:checked:before:bg-blue-200" checked>
                                <label for="notification_sound" class="text-sm text-gray-700 ms-3 dark:text-neutral-400">Ativar efeitos sonoros em resultados de exames Críticos.</label>
                            </div>
                        </div>

                        <div class="mb-4 mt-6">
                            <label class="block text-sm font-medium mb-2 dark:text-white">Densidade dos Grid de Dados</label>
                            <select class="py-2.5 px-3 mb-2 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-neutral-400 dark:focus:ring-neutral-600">
                                <option selected>Confortável (Padrão)</option>
                                <option>Compacto (Ideal p/ Tabelas Longas)</option>
                                <option>Ultra Compacto</option>
                            </select>
                        </div>

                        <div class="mt-8 flex justify-end gap-x-2">
                            <button type="submit" class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none">
                                Aplicar Nova Interface
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
