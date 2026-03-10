@extends('layouts.app')

@section('title', 'Visão Geral')
@section('subtitle', 'Acompanhamento do Processamento de Exames em Tempo Real.')

@section('actions')
    <a class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none" href="#">
        <x-heroicon-o-plus class="shrink-0 size-4" />
        Nova Requisição
    </a>
@endsection

@section('content')

<!-- Grid Stats -->
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
    
    <!-- Card 1 -->
    <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800">
        <div class="p-4 md:p-5 flex gap-x-4">
            <div class="shrink-0 flex justify-center items-center size-[46px] bg-gray-100 rounded-lg dark:bg-gray-800">
                <x-heroicon-o-beaker class="shrink-0 size-5 text-gray-600 dark:text-gray-400" />
            </div>
            <div class="grow">
                <div class="flex items-center gap-x-2">
                    <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-neutral-500">Exames em Análise</p>
                </div>
                <div class="mt-1 flex items-center gap-x-2">
                    <h3 class="text-xl sm:text-2xl font-medium text-gray-800 dark:text-neutral-200">
                        1,245
                    </h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 2 -->
    <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800">
        <div class="p-4 md:p-5 flex gap-x-4">
            <div class="shrink-0 flex justify-center items-center size-[46px] bg-red-100 rounded-lg dark:bg-red-800/30">
                <x-heroicon-o-exclamation-triangle class="shrink-0 size-5 text-red-600 dark:text-red-500" />
            </div>
            <div class="grow">
                <div class="flex items-center gap-x-2">
                    <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-neutral-500">Exames Atrasados</p>
                </div>
                <div class="mt-1 flex items-center gap-x-2">
                    <h3 class="text-xl sm:text-2xl font-medium text-red-600 dark:text-red-500">
                        12
                    </h3>
                    <span class="inline-flex items-center gap-x-1 py-0.5 px-2 rounded-full bg-red-100 text-red-900 dark:bg-red-800 dark:text-red-100 text-xs font-medium">
                        Urgência!
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800">
        <div class="p-4 md:p-5 flex gap-x-4">
            <div class="shrink-0 flex justify-center items-center size-[46px] bg-green-100 rounded-lg dark:bg-green-800/30">
                <x-heroicon-o-check-circle class="shrink-0 size-5 text-green-600 dark:text-green-500" />
            </div>
            <div class="grow">
                <div class="flex items-center gap-x-2">
                    <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-neutral-500">Concluídos Hoje</p>
                </div>
                <div class="mt-1 flex items-center gap-x-2">
                    <h3 class="text-xl sm:text-2xl font-medium text-gray-800 dark:text-neutral-200">
                        358
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4 -->
    <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800">
        <div class="p-4 md:p-5 flex gap-x-4">
            <div class="shrink-0 flex justify-center items-center size-[46px] bg-primary-100 rounded-lg dark:bg-primary-900/30">
                <x-heroicon-o-clock class="shrink-0 size-5 text-primary-600 dark:text-primary-500" />
            </div>
            <div class="grow">
                <div class="flex items-center gap-x-2">
                    <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-neutral-500">Tempo Médio (SLA)</p>
                </div>
                <div class="mt-1 flex items-center gap-x-2">
                    <h3 class="text-xl sm:text-2xl font-medium text-gray-800 dark:text-neutral-200">
                        5.4h
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts & Tables Row -->
<div class="grid lg:grid-cols-2 gap-4 sm:gap-6">
    
    <!-- Table Card List.js Demo -->
    <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800">
        <div class="p-4 md:p-5 border-b border-gray-200 dark:border-gray-800 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-200">Fila Crítica de Testes</h2>
            <button class="py-1 px-2 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-900 dark:border-gray-700 dark:text-white dark:hover:bg-gray-800">Ver Todos</button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Paciente</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Atraso</th>
                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <!-- Fila Demo -->
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">João Silva 👴</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-medium">+2h ( SLA )</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                            <span class="inline-flex items-center gap-x-1.5 py-1 px-2 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-800/30 dark:text-yellow-500">
                                <span class="size-1.5 inline-block rounded-full bg-yellow-800 dark:bg-yellow-500"></span>
                                Em Análise
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">Maria Oliveira</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-neutral-400">Normal</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="inline-flex items-center gap-x-1.5 py-1 px-2 rounded-lg text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800/30 dark:text-blue-500">
                                Coletado
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart Demo Card -->
    <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 h-96 p-4">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-200 mb-4">Volume de Exames (Últimos 7 dias)</h2>
        <div class="relative h-full w-full">
            <canvas id="examsVolumeChart"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js Init Block -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('examsVolumeChart');
        if (ctx) {
            new window.Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'],
                    datasets: [{
                        label: 'Exames',
                        data: [120, 190, 300, 250, 280, 110, 80],
                        backgroundColor: '#3b82f6', // primary-500
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: document.documentElement.classList.contains('dark') ? '#374151' : '#e5e7eb'
                            }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });
</script>
@endsection
