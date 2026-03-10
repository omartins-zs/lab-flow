<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white dark:bg-gray-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | LabFlow</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="h-full flex items-center justify-center bg-gray-50 dark:bg-gray-900">

    <div class="w-full max-w-md mx-auto p-6">
        <div class="mt-7 bg-white border border-gray-200 rounded-xl shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="p-4 sm:p-7">
                <div class="text-center">
                    <h1 class="block text-2xl font-bold text-gray-800 dark:text-white">Acesso ao Sistema</h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">
                        Bem-vindo(a) ao Lab<span class="font-normal">Flow</span>
                    </p>
                </div>

                <div class="mt-5">
                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="grid gap-y-4">
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm mb-2 dark:text-white">Endereço de e-mail</label>
                                <div class="relative">
                                    <input type="email" id="email" name="email" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-900 dark:border-gray-700 dark:text-neutral-400 dark:placeholder-neutral-500 @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" required aria-describedby="email-error" value="{{ old('email') }}">
                                    @error('email')
                                    <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3">
                                        <x-heroicon-s-exclamation-circle class="size-5 text-red-500" />
                                    </div>
                                    @enderror
                                </div>
                                @error('email')
                                <p class="text-sm text-red-600 mt-2" id="email-error">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Senha -->
                            <div>
                                <div class="flex justify-between items-center">
                                    <label for="senha" class="block text-sm mb-2 dark:text-white">Sua Senha</label>
                                </div>
                                <div class="relative">
                                    <input type="password" id="senha" name="senha" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-gray-900 dark:border-gray-700 dark:text-neutral-400 dark:placeholder-neutral-500" required>
                                </div>
                            </div>

                            <!-- Lembrar-me -->
                            <div class="flex items-center">
                                <div class="flex">
                                    <input id="remember-me" name="remember" type="checkbox" class="shrink-0 mt-0.5 border-gray-200 rounded text-primary-600 focus:ring-primary-500 dark:bg-gray-800 dark:border-gray-700 dark:checked:bg-primary-500 dark:checked:border-primary-500 dark:focus:ring-offset-gray-800">
                                </div>
                                <div class="ms-3">
                                    <label for="remember-me" class="text-sm dark:text-white">Lembrar neste computador</label>
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-primary-600 text-white hover:bg-primary-700 disabled:opacity-50 disabled:pointer-events-none">
                                Entrar na Plataforma
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
