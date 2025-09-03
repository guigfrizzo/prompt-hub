<!DOCTYPE html>
<html lang="pt-BR" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPT PromptHub</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Figtree', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            200: '#fecaca',
                            300: '#fca5a5',
                            400: '#f87171',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        html {
            min-height: 100vh;
        }
        
        body {
            font-family: 'Figtree', sans-serif;
            min-height: 100vh;
            background-color: #f9fafb;
            display: flex;
            flex-direction: column;
        }
        
        html.dark body {
            background-color: #111827;
            color: #e5e7eb;
        }
        
        .container {
            width: 100%;
            max-width: 1280px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        @media (min-width: 640px) {
            .container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }
        
        @media (min-width: 1024px) {
            .container {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }
        
        /* Dark mode toggle button */
        .theme-toggle {
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            background-color: rgba(239, 68, 68, 0.1);
        }

        .theme-toggle svg {
            width: 1.5rem;
            height: 1.5rem;
        }
    </style>
</head>
<body class="antialiased">
    <!-- Header/Navbar -->
    <header class="relative z-10 bg-white shadow-sm dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <div class="container mx-auto">
            <div class="flex items-center justify-between py-4">
                <!-- Logo e links esquerda -->
                <div class="flex items-center">
                    <a href="{{ route('prompts.index') }}" class="flex items-center">
                        <div class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-pink-600 mr-2">
                            GPT PromptHub
                        </div>
                    </a>
                </div>
                
                <!-- Links de navegação -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('prompts.index') }}" class="text-gray-600 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white transition">Prompts</a>
                    <a href="{{ route('prompts.explore') }}" class="text-gray-600 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white transition">
                        <span class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Explorar
                        </span>
                    </a>
                    
                    @auth
                        <a href="{{ route('prompts.create') }}" class="text-gray-600 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white transition">Criar Prompt</a>
                    @endauth
                    
                    <!-- Atalhos para IAs -->
                    <div class="flex items-center space-x-4 pl-4 border-l border-gray-200 dark:border-gray-700">
                        <!-- ChatGPT -->
                        <a href="https://chat.openai.com/" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-8 h-8 rounded-full bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 ring-1 ring-gray-200 dark:ring-gray-700 transition-all group" title="ChatGPT">
                            <img src="{{ asset('images/logo-openai.png') }}" alt="ChatGPT" class="w-5 h-5 group-hover:scale-110 transition-transform">
                        </a>
                        
                        <!-- Grok -->
                        <a href="https://grok.com/" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-8 h-8 rounded-full bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 ring-1 ring-gray-200 dark:ring-gray-700 transition-all group" title="Grok">
                            <img src="{{ asset('images/logo-grok.png') }}" alt="Grok" class="w-5 h-5 group-hover:scale-110 transition-transform">
                        </a>
                        
                        <!-- DeepSeek -->
                        <a href="https://chat.deepseek.com/" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-8 h-8 rounded-full bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 ring-1 ring-gray-200 dark:ring-gray-700 transition-all group" title="DeepSeek">
                            <img src="{{ asset('images/logo-deepseek.png') }}" alt="DeepSeek" class="w-5 h-5 group-hover:scale-110 transition-transform">
                        </a>
                    </div>
                </div>
                
                <!-- Authentication links -->
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('profile.dashboard') }}" class="flex items-center space-x-2 text-gray-600 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white transition">
                            @if(Auth::user()->avatar)
                                <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="h-8 w-8 rounded-full object-cover border border-gray-200 dark:border-gray-700">
                            @else
                                <div class="h-8 w-8 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center border border-gray-200 dark:border-gray-700">
                                    <span class="text-sm font-bold text-primary-600 dark:text-primary-400">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                </div>
                            @endif
                            <span class="hidden md:inline">{{ Auth::user()->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                Sair
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white transition">Entrar</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition">Cadastre-se</a>
                    @endauth
                    
                    <button id="theme-toggle" class="theme-toggle text-gray-500 dark:text-gray-400">
                        <svg class="sun hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                        </svg>
                        <svg class="moon hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main content -->
    <main class="py-8 flex-grow">
        <div class="container mx-auto">
            @if(session('success'))
                <div class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg relative mb-6" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg relative mb-6" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-800 py-3 border-t border-gray-100 dark:border-gray-700/50 mt-auto">
        <div class="container mx-auto">
            <div class="flex flex-row justify-between items-center text-xs">
                <div class="text-gray-400 dark:text-gray-500">
                    GPT PromptHub
                </div>
                <div class="text-gray-400 dark:text-gray-500">
                    &copy; {{ date('Y') }}
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Check for saved theme preference, otherwise use system preference
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }

        // Update icon visibility
        function updateThemeToggleIcon() {
            const isDark = document.documentElement.classList.contains('dark')
            document.querySelector('.sun').classList.toggle('hidden', isDark)
            document.querySelector('.moon').classList.toggle('hidden', !isDark)
        }

        // Initialize icon
        updateThemeToggleIcon()

        // Theme toggle button
        document.getElementById('theme-toggle').addEventListener('click', function() {
            document.documentElement.classList.toggle('dark')
            localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light'
            updateThemeToggleIcon()
        })
    </script>
</body>
</html>
