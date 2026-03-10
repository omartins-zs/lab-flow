@extends('layouts.app')

@section('title', 'Meu Perfil')

@section('content')
<main class="w-full relative px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
    <div class="sm:flex sm:items-center sm:justify-between px-2 mb-8 mt-2">
        <div class="mb-4 sm:mb-0">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">Meu Perfil</h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-neutral-400">Gerencie suas informações pessoais e configurações de segurança.</p>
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

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm dark:bg-gray-800 dark:border-gray-700">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-neutral-200">
                Informações Básicas
            </h2>
        </div>
        <!-- End Header -->

        <div class="p-6 sm:pt-10 sm:pb-8">
            <form action="{{ route('perfil.update') }}" method="POST">
                @csrf
                <div class="grid sm:grid-cols-12 gap-2 sm:gap-6">
                    <div class="sm:col-span-3">
                        <label class="inline-block text-sm text-gray-800 mt-2.5 dark:text-neutral-200">
                            Foto de Perfil
                        </label>
                    </div>
                    <div class="sm:col-span-9">
                        <div class="flex items-center gap-5">
                            <img class="inline-block size-16 rounded-full ring-2 ring-white dark:ring-gray-800" src="https://ui-avatars.com/api/?name={{ urlencode($user->nome ?? 'Usuario') }}&background=3b82f6&color=fff&size=128" alt="Current Profile Picture">
                            <div class="flex gap-x-2">
                                <div>
                                    <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700" onclick="Swal.fire('Função Indisponível', 'Upload de avatar customizado será implementado numa versão futura.', 'info')">
                                        <x-heroicon-o-arrow-up-tray class="shrink-0 size-4" />
                                        Alterar foto
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="nome" class="inline-block text-sm text-gray-800 mt-2.5 dark:text-neutral-200">
                            Nome Completo
                        </label>
                    </div>
                    <div class="sm:col-span-9">
                        <input id="nome" type="text" name="nome" value="{{ $user->nome }}" class="py-2 px-3 block w-full border-gray-200 shadow-sm text-sm rounded-lg focus:border-primary-500 focus:ring-primary-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" required>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="email" class="inline-block text-sm text-gray-800 mt-2.5 dark:text-neutral-200">
                            Endereço de E-mail
                        </label>
                    </div>
                    <div class="sm:col-span-9">
                        <input id="email" type="email" name="email" value="{{ $user->email }}" class="py-2 px-3 block w-full border-gray-200 shadow-sm text-sm rounded-lg focus:border-primary-500 focus:ring-primary-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" required>
                    </div>

                    <div class="sm:col-span-3">
                        <label class="inline-block text-sm text-gray-800 mt-2.5 dark:text-neutral-200">
                            Nível de Acesso (Perfil)
                        </label>
                    </div>
                    <div class="sm:col-span-9">
                        <!-- Readonly pois perfil altera roles e é complexo -->
                        <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-800/30 dark:text-primary-500">
                            {{ $user->perfil->value ?? 'Usuário do Sistema' }}
                        </span>
                        <p class="mt-2 text-sm text-gray-500 dark:text-neutral-500">Contacte o administrador para alterar suas permissões funcionais.</p>
                    </div>
                </div>
                
                <hr class="my-8 border-gray-200 dark:border-gray-700">
                <h3 class="text-sm font-semibold text-gray-800 mb-6 dark:text-neutral-200">Segurança da Conta</h3>

                <div class="grid sm:grid-cols-12 gap-2 sm:gap-6">
                    <div class="sm:col-span-3">
                        <label for="current_password" class="inline-block text-sm text-gray-800 mt-2.5 dark:text-neutral-200">
                            Senha Atual
                        </label>
                    </div>
                    <div class="sm:col-span-9">
                        <input id="current_password" type="password" name="current_password" class="py-2 px-3 block w-full border-gray-200 shadow-sm text-sm rounded-lg focus:border-primary-500 focus:ring-primary-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="••••••••">
                    </div>

                    <div class="sm:col-span-3">
                        <label for="new_password" class="inline-block text-sm text-gray-800 mt-2.5 dark:text-neutral-200">
                            Nova Senha
                        </label>
                    </div>
                    <div class="sm:col-span-9">
                        <input id="new_password" type="password" name="new_password" class="py-2 px-3 block w-full border-gray-200 shadow-sm text-sm rounded-lg focus:border-primary-500 focus:ring-primary-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Mínimo 8 caracteres">
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-x-2">
                    <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                        Cancelar Alterações
                    </button>
                    <button type="submit" class="py-2 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 focus:outline-none focus:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none">
                        Salvar Informações
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
