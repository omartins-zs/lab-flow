<header class="fixed top-0 inset-x-0 flex flex-wrap max-w-full z-50 w-full bg-white border-b border-gray-200 text-sm py-2.5 sm:py-4 lg:ps-64 dark:bg-gray-900 dark:border-gray-800">
    <nav class="flex basis-full items-center w-full mx-auto px-4 sm:px-6 relative" aria-label="Global">
        <div class="me-5 lg:me-0 lg:hidden">
            <!-- Sidebar Toggle Button (Mobile) -->
            <button type="button" class="py-2 px-3 flex justify-center items-center gap-x-1.5 text-xs rounded-lg border border-gray-200 bg-white text-gray-800 shadow-sm hover:bg-gray-50 focus:outline-none focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-900 dark:border-gray-700 dark:text-white dark:hover:bg-gray-800 dark:focus:bg-gray-800" data-hs-overlay="#application-sidebar" aria-controls="application-sidebar" aria-label="Toggle navigation">
                <x-heroicon-o-bars-3 class="shrink-0 size-4" />
                <span class="sr-only">Toggle Sidebar</span>
            </button>
        </div>

        <!-- Logo Area (Mobile only as Sidebar has Desktop logo) -->
        <a class="flex-none rounded-xl text-xl inline-block font-semibold focus:outline-none focus:opacity-80 lg:hidden" href="/" aria-label="LabFlow">
            <span class="text-primary-600 dark:text-primary-500 tracking-tight">Lab<span class="font-light text-gray-800 dark:text-white">Flow</span></span>
        </a>

        <!-- Right Side Nav -->
        <div class="w-full flex items-center justify-end ms-auto sm:justify-between sm:gap-x-3 sm:order-3">
            <div class="sm:hidden">
                <button type="button" class="w-[38px] h-[38px] inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-full border border-transparent text-gray-800 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-gray-700">
                    <x-heroicon-o-magnifying-glass class="shrink-0 size-4" />
                </button>
            </div>

            <!-- Search Field (Desktop) -->
            <div class="hidden sm:block">
                <label for="icon" class="sr-only">Buscar</label>
                <div class="relative min-w-72 md:min-w-80">
                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                        <x-heroicon-o-magnifying-glass class="shrink-0 size-4 text-gray-400 dark:text-neutral-400" />
                    </div>
                    <input type="text" id="icon" name="icon" class="py-2 px-4 ps-11 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-800 dark:border-gray-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Buscar paciente ou exame...">
                </div>
            </div>

            <!-- Profile & Dark Mode -->
            <div class="flex flex-row items-center justify-end gap-2">
                <button type="button" id="theme-toggle" class="w-[38px] h-[38px] inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-full border border-transparent text-gray-800 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-gray-700">
                    <x-heroicon-o-moon class="shrink-0 size-4 block dark:hidden" id="theme-toggle-dark-icon" />
                    <x-heroicon-o-sun class="shrink-0 size-4 hidden dark:block text-yellow-500" id="theme-toggle-light-icon" />
                </button>

                <!-- Notification Dropdown -->
                <div class="hs-dropdown [--placement:bottom-right] relative inline-flex opacity-0 transition-opacity duration-300" style="opacity: 1;">
                    <button id="hs-dropdown-notifications" type="button" class="hs-dropdown-toggle w-[38px] h-[38px] relative inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-full border border-transparent text-gray-800 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-gray-700" aria-haspopup="menu" aria-expanded="false" aria-label="Notificações">
                        <x-heroicon-o-bell class="shrink-0 size-4" />
                        <!-- Badge -->
                        <span class="absolute top-1 end-1.5 size-2 bg-red-500 rounded-full"></span>
                    </button>

                    <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden w-72 bg-white shadow-md rounded-lg p-2 dark:bg-gray-800 dark:border dark:border-gray-700" aria-labelledby="hs-dropdown-notifications">
                        <div class="py-2 px-3 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="font-semibold text-gray-800 dark:text-white">Notificações</h3>
                        </div>
                        <div class="mt-2 py-2 flex flex-col gap-2">
                            <a class="flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-primary-500 dark:text-neutral-400 dark:hover:bg-gray-700 dark:hover:text-neutral-300" href="#" onclick="Swal.fire('Resultado Pronto', 'Exame de Hemograma do paciente João Silva foi concluído e está aguardando assinatura.', 'info')">
                                <span class="size-8 flex justify-center items-center rounded-full bg-blue-100 text-blue-600 dark:bg-blue-800 dark:text-blue-200">
                                    <x-heroicon-o-beaker class="shrink-0 size-4" />
                                </span>
                                <div>
                                    <p class="font-medium text-gray-800 dark:text-white">Resultado Pronto</p>
                                    <p class="text-xs text-gray-500 dark:text-neutral-500">Há 5 minutos</p>
                                </div>
                            </a>
                            <a class="flex items-center gap-x-3 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-primary-500 dark:text-neutral-400 dark:hover:bg-gray-700 dark:hover:text-neutral-300" href="#" onclick="Swal.fire('Nova Requisição', 'O Clínico Geral Dr. Marcos enviou 3 novos pedidos com prioridade Urgente.', 'warning')">
                                <span class="size-8 flex justify-center items-center rounded-full bg-orange-100 text-orange-600 dark:bg-orange-800 dark:text-orange-200">
                                    <x-heroicon-o-document-text class="shrink-0 size-4" />
                                </span>
                                <div>
                                    <p class="font-medium text-gray-800 dark:text-white">Nova Requisição</p>
                                    <p class="text-xs text-gray-500 dark:text-neutral-500">Há 2 horas</p>
                                </div>
                            </a>
                        </div>
                        <div class="py-2 px-3 border-t border-gray-200 text-center dark:border-gray-700">
                            <a class="text-xs font-medium text-primary-600 hover:underline dark:text-primary-500" href="#" onclick="Swal.fire('Central de Notificações', 'Página completa de histórico de notificações está em desenvolvimento.', 'info')">Ver todas as notificações</a>
                        </div>
                    </div>
                </div>

                <!-- Dropdown -->
                <div class="hs-dropdown [--placement:bottom-right] relative inline-flex">
                    <button id="hs-dropdown-with-header" type="button" class="hs-dropdown-toggle w-[38px] h-[38px] inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-full border border-transparent text-gray-800 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-gray-700" aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                        <img class="inline-block size-[38px] rounded-full ring-2 ring-white dark:ring-gray-800" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nome ?? 'Admin User') }}&background=3b82f6&color=fff" alt="User Image">
                    </button>

                    <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-60 bg-white shadow-md rounded-lg p-2 dark:bg-gray-800 dark:border dark:border-gray-700" aria-labelledby="hs-dropdown-with-header">
                        <div class="py-3 px-5 -m-2 bg-gray-100 rounded-t-lg dark:bg-gray-700">
                            <p class="text-sm text-gray-500 dark:text-neutral-400">Logado como: {{ Auth::user()->perfil->value ?? 'Sistema' }}</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-neutral-300">{{ Auth::user()->email ?? 'admin@labflow.com' }}</p>
                        </div>
                        <div class="mt-2 py-2 first:pt-0 last:pb-0">
                            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-primary-500 dark:text-neutral-400 dark:hover:bg-gray-700 dark:hover:text-neutral-300" href="{{ route('perfil.index') }}">
                                <x-heroicon-o-user class="shrink-0 size-4" />
                                Meu Perfil
                            </a>
                            <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:ring-2 focus:ring-primary-500 dark:text-neutral-400 dark:hover:bg-gray-700 dark:hover:text-neutral-300" href="{{ route('configuracoes.index') }}">
                                <x-heroicon-o-cog-8-tooth class="shrink-0 size-4" />
                                Configurações
                            </a>
                            <hr class="my-2 border-gray-200 dark:border-gray-700">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-red-600 hover:bg-red-50 focus:ring-2 focus:ring-red-500 dark:text-red-500 dark:hover:bg-gray-700">
                                    <x-heroicon-o-arrow-left-on-rectangle class="shrink-0 size-4" />
                                    Sair do Sistema
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>

<script>
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

    // Mudar ícones no primeiro log load
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        themeToggleLightIcon.classList.remove('hidden');
        themeToggleDarkIcon.classList.add('hidden');
    } else {
        themeToggleLightIcon.classList.add('hidden');
        themeToggleDarkIcon.classList.remove('hidden');
    }

    themeToggleBtn.addEventListener('click', function() {
        // Toggle de ícones
        themeToggleDarkIcon.classList.toggle('hidden');
        themeToggleLightIcon.classList.toggle('hidden');

        // Toggle real do Tailwind localstorage
        if (localStorage.getItem('color-theme')) {
            if (localStorage.getItem('color-theme') === 'light') {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            }
        } else {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        }
    });
</script>
