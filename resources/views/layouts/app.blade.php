<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50 dark:bg-gray-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | LabFlow</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Vite CSS/JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine (Opcional, mas útil caso mesclemos algo depois) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Script para Modo Escuro Automático do Tailwind -->
    <script>
        // Check for Dark Mode preference on Load
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="h-full">

    <!-- Header Navbar -->
    @include('partials.header')

    <!-- Sidebar Lateral Oculta/Mostrada no Mobile -->
    @include('partials.sidebar')

    <!-- Main Content Wrapper (Margem lateral no Desktop acompanhando o tamanho da Sidebar) -->
    <div class="w-full pt-10 px-4 sm:px-6 md:px-8 lg:ps-72 pb-10 mt-12 transition-all duration-300">
        <!-- Page Header / Breadcrumbs -->
        <header class="mb-5 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-gray-200">
                    @yield('title', 'Dashboard')
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-neutral-500">
                    @yield('subtitle', 'Visão geral do sistema de laboratório.')
                </p>
            </div>
            
            <div class="mt-4 sm:mt-0 flex gap-2">
                @yield('actions')
            </div>
        </header>

        <!-- Dynamic Content -->
        <main>
            @yield('content')
        </main>
    </div>

</body>
</html>
