@extends('layouts.app')

@section('title')
Requisição #{{ $requisicao->id }}
@endsection

@section('subtitle', 'Visualização de Dados e Anexação de Laudos do Paciente.')

@section('actions')
    <div class="inline-flex gap-x-2">
        @if($requisicao->status === \App\Domain\Exames\Enums\StatusExameEnum::SOLICITADO)
            <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200 shadow-sm border border-gray-200 dark:border-gray-700">
                <span class="size-1.5 inline-block rounded-full bg-gray-500"></span>
                Aguardando Coleta
            </span>
        @elseif($requisicao->status === \App\Domain\Exames\Enums\StatusExameEnum::CONCLUIDO)
            <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-500 shadow-sm border border-green-200 dark:border-green-700">
                <span class="size-1.5 inline-block rounded-full bg-green-500"></span>
                Concluído (Disponível)
            </span>
        @else
            <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-500 shadow-sm border border-yellow-200 dark:border-yellow-700">
                <span class="size-1.5 inline-block rounded-full bg-yellow-500"></span>
                Processamento
            </span>
        @endif
        
        <span class="py-1.5 px-3 inline-flex items-center gap-x-2 text-xs font-bold rounded-full bg-primary-100 dark:bg-primary-900 border border-transparent text-primary-800 dark:text-primary-300">
            🔥 {{ $requisicao->prioridade_calculada }} PTS (Rating Fila)
        </span>
    </div>
@endsection

@section('content')

<div class="grid lg:grid-cols-3 gap-4 sm:gap-6">
    <!-- Coluna 1 da Esquerda: Ficha do Paciente (2/3 da tela) -->
    <div class="lg:col-span-2 flex flex-col gap-4 sm:gap-6">
        
        <!-- Bloco 1: Informações Cadastrais -->
        <div class="bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-200 mb-4 border-b pb-2 dark:border-gray-700">Ficha do Paciente</h2>
            <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 dark:text-gray-400">
                <div>
                    <p class="font-medium text-gray-800 dark:text-neutral-200">Nome Completo:</p>
                    <p>{{ $requisicao->paciente->nome }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-800 dark:text-neutral-200">CPF/Documento:</p>
                    <p>{{ $requisicao->paciente->documento }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-800 dark:text-neutral-200">Idade / Nascimento:</p>
                    <p>{{ \Carbon\Carbon::parse($requisicao->paciente->data_nascimento)->age }} anos ({{ \Carbon\Carbon::parse($requisicao->paciente->data_nascimento)->format('d/m/Y') }})</p>
                </div>
                <div>
                    <p class="font-medium text-gray-800 dark:text-neutral-200">E-mail de Contato:</p>
                    <p>{{ $requisicao->paciente->email ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Bloco 2: Informações Técnicas do Exame -->
        <div class="bg-white border text-left border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-200 mb-4 border-b pb-2 dark:border-gray-700">Procedimento do Exame</h2>
            <div class="space-y-4 text-sm">
                <div class="flex items-center justify-between border-b pb-2 dark:border-gray-700">
                    <span class="text-gray-500 dark:text-gray-400 font-medium">Procedimento Solicitado:</span>
                    <span class="text-gray-800 dark:text-gray-200 font-semibold uppercase">{{ $requisicao->exame->nome }}</span>
                </div>
                <div class="flex items-center justify-between border-b pb-2 dark:border-gray-700">
                    <span class="text-gray-500 dark:text-gray-400 font-medium">SLA Laboratório:</span>
                    <span class="text-gray-800 dark:text-gray-200">Em até {{ number_format($requisicao->exame->horas_maximas_processamento, 0) }}h</span>
                </div>
                <div class="flex items-center justify-between border-b pb-2 dark:border-gray-700">
                    <span class="text-gray-500 dark:text-gray-400 font-medium">Médico Solicitante:</span>
                    <span class="text-gray-800 dark:text-gray-200">{{ $requisicao->solicitante->nome ?? 'Sistema' }}</span>
                </div>
            </div>
            <div class="mt-4 p-4 rounded-lg bg-red-50 dark:bg-red-900/10 border border-red-100 dark:border-red-900/30 text-sm text-red-800 dark:text-red-400">
                <div class="flex">
                    <div class="shrink-0">
                        <x-heroicon-s-exclamation-triangle class="h-5 w-5 text-red-500 mt-0.5" />
                    </div>
                    <div class="ms-3">
                        <h3 class="text-sm font-semibold">Decisão do Motor de Inteligência Artificial: Nível {{ $requisicao->nivel_urgencia->value }}</h3>
                        <div class="mt-1 text-xs">
                            O sistema interceptou este exame em sua criação e avaliou via Strategy Design Patterns a idade e as condições somando os Fatores Bônus. 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Coluna 2 da Direita: Uploader FilePond (1/3 da tela) -->
    <div class="flex flex-col gap-4 sm:gap-6">
        <div class="bg-white border border-gray-200 shadow-sm rounded-xl dark:bg-gray-900 dark:border-gray-800 p-6 h-full flex flex-col justify-center text-center">
            
            <div class="mb-4">
                <div class="inline-flex justify-center items-center size-[46px] rounded-full bg-blue-100 border-4 border-blue-50 dark:bg-blue-900 dark:border-blue-900/50">
                    <x-heroicon-s-arrow-up-tray class="size-5 text-primary-600 dark:text-primary-500" />
                </div>
                <h3 class="mt-2 text-lg font-semibold text-gray-800 dark:text-white">Gerenciar Laudo</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-neutral-500">Faça o upload do resultado PDF analisado no laboratório.</p>
            </div>

            <!-- Upload Zone FilePond -->
            <input type="file" 
                class="filepond"
                name="laudo" 
                data-max-file-size="5MB" />
        </div>
    </div>
</div>

<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet" />
<link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet" />

<style>
/* Resetando a paleta de cores do Drag and Drop original pro Tailwind */
.filepond--root { border-radius: 0.5rem; font-family: inherit; }
.filepond--panel-root { background-color: var(--color-primary-50); border: 2px dashed #bfdbfe; }
.dark .filepond--panel-root { background-color: rgba(30, 64, 175, 0.1); border-color: rgba(30, 64, 175, 0.5); }
.filepond--drop-label { color: var(--color-primary-700); font-weight: 500;}
.dark .filepond--drop-label { color: #bfdbfe; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Intercept de Sessão Flash para SweetAlert2 nativo estilo Apple/Notion
        @if(session('success'))
            window.Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session("success") }}',
                showConfirmButton: false,
                timer: 4500,
                timerProgressBar: true,
                background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
                color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#1f2937',
            });
        @endif

        // FilePond Setup Interativo Spatie/JSON
        if (window.FilePond) {
            // Register image preview
            // (Assumindo que passamos via CDN ou foi compilado no app.js, caso não, vai carregar o base module)
            
            const pond = window.FilePond.create(document.querySelector('.filepond'), {
                labelIdle: 'Arraste e solte o Laudo ou <span class="filepond--label-action"> Procure em Seu PC </span>',
                server: {
                    process: {
                        url: '{{ route("requisicoes.upload", $requisicao->id) }}',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        onload: (response) => {
                           window.Swal.fire({
                                icon: 'success',
                                title: 'Laudo anexado e Finalizado',
                                text: 'O Médico agora foi notificado via sistema!',
                                confirmButtonColor: '#3b82f6',
                            });
                        }
                    }
                }
            });
        }
    });
</script>
@endsection
