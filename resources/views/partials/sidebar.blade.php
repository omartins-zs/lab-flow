<aside id="application-sidebar" class="hs-overlay [--auto-close:lg] [-transform-translate-x-full] transition-all duration-300 transform hidden fixed inset-y-0 start-0 z-[60] w-64 bg-white border-e border-gray-200 lg:block lg:translate-x-0 lg:end-auto lg:bottom-0 dark:bg-gray-900 dark:border-gray-800">
    <div class="px-8 pt-6">
        <!-- Logo -->
        <a class="flex-none rounded-xl text-2xl inline-block font-bold focus:outline-none focus:opacity-80" href="/" aria-label="LabFlow">
            <span class="text-primary-600 dark:text-primary-500 tracking-tight">Lab<span class="font-light text-gray-800 dark:text-white">Flow</span></span>
        </a>
    </div>

    <!-- Navigation Scroll Area -->
    <nav class="hs-accordion-group p-6 w-full flex flex-col flex-wrap" data-hs-accordion-always-open>
        <ul class="space-y-1.5 flex flex-col pt-2">
            <li>
                <a class="flex items-center gap-x-3 py-2.5 px-3 rounded-lg text-sm font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-white" href="/">
                    <x-heroicon-s-home class="shrink-0 size-5 text-primary-600 dark:text-primary-500" />
                    Dashboard
                </a>
            </li>

            <li class="pt-4 pb-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider dark:text-gray-500">Fluxos</span>
            </li>

            <!-- Accordion Requisicoes -->
            <li class="hs-accordion" id="requisicoes-accordion">
                <button type="button" class="hs-accordion-toggle hs-accordion-active:text-primary-600 hs-accordion-active:hover:bg-transparent w-full text-start flex items-center gap-x-3.5 py-2.5 px-3 rounded-lg text-sm text-gray-700 hover:bg-gray-100 dark:bg-gray-900 dark:hover:bg-gray-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:hs-accordion-active:text-primary-500">
                    <x-heroicon-o-clipboard-document-list class="shrink-0 size-5" />
                    Requisições
                    <x-heroicon-o-chevron-up class="hs-accordion-active:block ms-auto hidden size-4" />
                    <x-heroicon-o-chevron-down class="hs-accordion-active:hidden ms-auto block size-4" />
                </button>

                <div id="requisicoes-accordion-sub" class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="requisicoes-accordion">
                    <ul class="pt-2 ps-2">
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-gray-700 rounded-lg hover:bg-gray-100 dark:bg-gray-900 dark:text-neutral-400 dark:hover:bg-gray-800 dark:hover:text-neutral-300" href="{{ route('requisicoes.create') }}">
                                Criar Nova
                            </a>
                        </li>
                        <li>
                            <a class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm text-gray-700 rounded-lg hover:bg-gray-100 dark:bg-gray-900 dark:text-neutral-400 dark:hover:bg-gray-800 dark:hover:text-neutral-300" href="#">
                                Fila de Espera (Painel)
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            
            <li>
                <a class="flex items-center gap-x-3 py-2.5 px-3 rounded-lg text-sm text-gray-700 hover:bg-gray-100 dark:text-neutral-400 dark:hover:bg-gray-800 dark:hover:text-neutral-300" href="#">
                    <x-heroicon-o-beaker class="shrink-0 size-5" />
                    Resultados & Laudos
                </a>
            </li>

            <li class="pt-4 pb-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider dark:text-gray-500">Cadastros</span>
            </li>

            <li>
                <a class="flex items-center gap-x-3 py-2.5 px-3 rounded-lg text-sm text-gray-700 hover:bg-gray-100 dark:text-neutral-400 dark:hover:bg-gray-800 dark:hover:text-neutral-300" href="{{ route('pacientes.index') }}">
                    <x-heroicon-o-user-group class="shrink-0 size-5" />
                    Pacientes
                </a>
            </li>
            <li>
                <a class="flex items-center gap-x-3 py-2.5 px-3 rounded-lg text-sm text-gray-700 hover:bg-gray-100 dark:text-neutral-400 dark:hover:bg-gray-800 dark:hover:text-neutral-300 {{ request()->routeIs('exames.*') ? 'bg-gray-100 font-semibold dark:bg-gray-800 text-gray-900 dark:text-gray-100' : '' }}" href="{{ route('exames.index') }}">
                    <x-heroicon-o-document-magnifying-glass class="shrink-0 size-5" />
                    Tipos de Exame
                </a>
            </li>
            <li>
                <a class="flex items-center gap-x-3 py-2.5 px-3 rounded-lg text-sm text-gray-700 hover:bg-gray-100 dark:text-neutral-400 dark:hover:bg-gray-800 dark:hover:text-neutral-300 {{ request()->routeIs('usuarios.*') ? 'bg-gray-100 font-semibold dark:bg-gray-800 text-gray-900 dark:text-gray-100' : '' }}" href="{{ route('usuarios.index') }}">
                    <x-heroicon-o-users class="shrink-0 size-5" />
                    Usuários
                </a>
            </li>
        </ul>
    </nav>
</aside>
