<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GPT PromptHub - Sua Biblioteca de Prompts para IA</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CSS direto da CDN para garantir que o estilo seja carregado -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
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
    
    <!-- Estilo adicional para garantir que elementos básicos funcionem -->
    <style>
        body {
            font-family: 'Figtree', sans-serif;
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
    </style>
</head>
<body class="antialiased bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-black min-h-screen">
    <!-- Partículas animadas para o fundo (decorativo) -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-primary-600/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 left-0 w-1/2 h-1/2 bg-blue-600/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-1/3 h-1/3 bg-purple-600/5 rounded-full blur-3xl"></div>
    </div>

    <!-- Cabeçalho com navegação -->
    <header class="relative z-10">
        <nav class="container mx-auto px-6 py-6 flex items-center justify-between">
            <div class="flex items-center">
                <div class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-pink-600">
                    GPT PromptHub
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-6">
                <a href="#features" class="text-gray-700 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white transition">Recursos</a>
                <a href="#how-it-works" class="text-gray-700 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white transition">Como Funciona</a>
                @if (Route::has('login'))
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ route('prompts.index') }}" class="text-gray-700 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white transition">Meus Prompts</a>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition">
                                Sair
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary-600 dark:text-gray-300 dark:hover:text-white transition">Entrar</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition">Cadastre-se</a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
            <!-- Menu mobile -->
            <div class="md:hidden">
                <button type="button" class="text-gray-700 dark:text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </nav>
    </header>

    <!-- Seção Hero com animação -->
    <section class="relative py-20 lg:py-32 overflow-hidden">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="max-w-2xl">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 text-gray-900 dark:text-white">
                        Centralize e Organize seus 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-pink-600">Prompts de IA</span>
                    </h1>
                    <p class="text-xl text-gray-600 dark:text-gray-300 mb-8">
                        Crie, salve e compartilhe prompts para Chat GPT, Gemini, Claude e outros modelos de IA. Sua biblioteca pessoal para maximizar a produtividade com inteligência artificial.
                    </p>
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        @auth
                            <a href="{{ route('prompts.index') }}" class="px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg text-center transition duration-300 transform hover:-translate-y-1">
                                Meus Prompts
                            </a>
                            <a href="{{ route('prompts.create') }}" class="px-6 py-3 border-2 border-primary-600 text-primary-600 hover:bg-primary-50 dark:hover:bg-gray-800 font-medium rounded-lg text-center transition duration-300 transform hover:-translate-y-1">
                                Criar Prompt
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg text-center transition duration-300 transform hover:-translate-y-1">
                                Comece Agora
                            </a>
                            <a href="{{ route('login') }}" class="px-6 py-3 border-2 border-primary-600 text-primary-600 hover:bg-primary-50 dark:hover:bg-gray-800 font-medium rounded-lg text-center transition duration-300 transform hover:-translate-y-1">
                                Faça Login
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="relative">
                    <!-- Mockup de interface -->
                    <div class="relative mx-auto w-full max-w-md md:max-w-lg lg:max-w-xl rounded-2xl bg-white dark:bg-gray-800 shadow-xl transform rotate-2 transition hover:rotate-0 hover:scale-105 duration-500">
                        <div class="w-full h-full rounded-2xl overflow-hidden border-2 border-gray-100 dark:border-gray-700">
                            <div class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 px-4 py-3 flex items-center">
                                <div class="flex space-x-1.5">
                                    <div class="w-3 h-3 rounded-full bg-primary-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                </div>
                                <div class="mx-auto text-xs text-gray-500 dark:text-gray-400">prompt-example.md</div>
                            </div>
                            <div class="p-5 font-mono text-sm text-gray-800 dark:text-gray-300">
                                <div class="flex space-x-2 text-gray-500 dark:text-gray-400">
                                    <span>#</span>
                                    <span class="text-primary-600 dark:text-primary-400">Gerador de Conteúdo</span>
                                </div>
                                <div class="mt-4">
                                    <span class="text-gray-700 dark:text-gray-200">Você é um especialista em marketing digital.</span>
                                </div>
                                <div class="mt-2">
                                    <span class="text-gray-700 dark:text-gray-200">Crie um post para Instagram sobre:</span>
                                    <span class="text-primary-600 dark:text-primary-400">{tema}</span>
                                </div>
                                <div class="mt-2">
                                    <span class="text-gray-700 dark:text-gray-200">Inclua:</span>
                                </div>
                                <div class="mt-1 pl-4">
                                    <span class="text-gray-700 dark:text-gray-200">- Texto cativante</span>
                                </div>
                                <div class="pl-4">
                                    <span class="text-gray-700 dark:text-gray-200">- 5 hashtags relevantes</span>
                                </div>
                                <div class="pl-4">
                                    <span class="text-gray-700 dark:text-gray-200">- Call-to-action</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Decoração de fundo -->
                    <div class="absolute -bottom-6 -right-6 w-64 h-64 bg-gradient-to-br from-pink-200 to-primary-200 dark:from-pink-900/30 dark:to-primary-900/30 rounded-full blur-3xl opacity-70 -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção de recursos -->
    <section id="features" class="py-20 bg-white dark:bg-gray-900 relative">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-900 dark:text-white">Recursos Poderosos</h2>
                <p class="text-lg text-gray-600 dark:text-gray-400">Tudo o que você precisa para gerenciar seus prompts de IA em um só lugar.</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-xl border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition">
                    <div class="w-14 h-14 bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 rounded-lg flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Organize por Categorias</h3>
                    <p class="text-gray-600 dark:text-gray-400">Categorize seus prompts por temas, projetos ou ferramentas de IA para encontrar rapidamente o que precisa.</p>
                </div>
                
                <!-- Card 2 -->
                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-xl border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition">
                    <div class="w-14 h-14 bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 rounded-lg flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Favoritos</h3>
                    <p class="text-gray-600 dark:text-gray-400">Marque seus prompts mais utilizados como favoritos para acesso rápido e fácil quando precisar.</p>
                </div>
                
                <!-- Card 3 -->
                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-xl border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition">
                    <div class="w-14 h-14 bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 rounded-lg flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">Copiar com Um Clique</h3>
                    <p class="text-gray-600 dark:text-gray-400">Copie instantaneamente seus prompts para usar com qualquer modelo de IA com apenas um clique.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção de como funciona -->
    <section id="how-it-works" class="py-20 bg-gray-50 dark:bg-black relative">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-900 dark:text-white">Como Funciona</h2>
                <p class="text-lg text-gray-600 dark:text-gray-400">Três simples passos para maximizar sua produtividade com IA.</p>
            </div>
            
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Passo 1 -->
                <div class="relative">
                    <div class="relative z-10">
                        <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg mb-8">
                            <div class="absolute -top-5 -left-5 w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center text-xl font-bold">1</div>
                            <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-white pt-4">Crie sua conta</h3>
                            <p class="text-gray-600 dark:text-gray-400">Registre-se gratuitamente para ter seu espaço pessoal e gerenciar todos os seus prompts.</p>
                        </div>
                    </div>
                    <div class="hidden lg:block absolute h-4 w-full top-20 right-0 z-0">
                        <div class="h-1 bg-primary-200 dark:bg-primary-900/50 w-full"></div>
                        <div class="absolute right-0 top-1/2 -translate-y-1/2 h-3 w-3 bg-primary-600 rounded-full"></div>
                    </div>
                </div>
                
                <!-- Passo 2 -->
                <div class="relative mt-12 lg:mt-20">
                    <div class="relative z-10">
                        <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg mb-8">
                            <div class="absolute -top-5 -left-5 w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center text-xl font-bold">2</div>
                            <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-white pt-4">Adicione seus prompts</h3>
                            <p class="text-gray-600 dark:text-gray-400">Crie novos prompts ou adicione os que você já usa para organizá-los por categorias.</p>
                        </div>
                    </div>
                    <div class="hidden lg:block absolute h-4 w-full top-20 left-0 z-0">
                        <div class="h-1 bg-primary-200 dark:bg-primary-900/50 w-full"></div>
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 h-3 w-3 bg-primary-600 rounded-full"></div>
                    </div>
                </div>
                
                <!-- Passo 3 -->
                <div class="relative mt-12 lg:mt-0">
                    <div class="relative z-10">
                        <div class="bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg">
                            <div class="absolute -top-5 -left-5 w-12 h-12 bg-primary-600 text-white rounded-full flex items-center justify-center text-xl font-bold">3</div>
                            <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-white pt-4">Use onde quiser</h3>
                            <p class="text-gray-600 dark:text-gray-400">Acesse e utilize seus prompts em qualquer modelo de IA, em qualquer dispositivo, a qualquer momento.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-gradient-to-br from-primary-600 to-pink-600 text-white relative overflow-hidden">
        <!-- Formas decorativas -->
        <div class="absolute inset-0 overflow-hidden opacity-10">
            <div class="absolute top-0 -right-20 w-72 h-72 bg-white rounded-full"></div>
            <div class="absolute bottom-0 -left-20 w-72 h-72 bg-white rounded-full"></div>
        </div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Pronto para Organizar seus Prompts?</h2>
                <p class="text-xl opacity-90 mb-10">Crie sua conta gratuitamente e comece a construir sua biblioteca de prompts hoje mesmo.</p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    @auth
                        <a href="{{ route('prompts.index') }}" class="px-8 py-4 bg-white text-primary-600 hover:bg-gray-100 font-medium rounded-lg text-center transition">
                            Acessar Meus Prompts
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-primary-600 hover:bg-gray-100 font-medium rounded-lg text-center transition">
                            Criar Conta Gratuita
                        </a>
                        <a href="{{ route('login') }}" class="px-8 py-4 bg-transparent border-2 border-white hover:bg-white/10 font-medium rounded-lg text-center transition">
                            Já Tenho Conta
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-900 py-12">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-pink-600 mb-6 md:mb-0">
                    GPT PromptHub
                </div>
                <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-8">
                    <a href="#features" class="text-gray-600 hover:text-primary-600 dark:text-gray-400 dark:hover:text-white transition">Recursos</a>
                    <a href="#how-it-works" class="text-gray-600 hover:text-primary-600 dark:text-gray-400 dark:hover:text-white transition">Como Funciona</a>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('prompts.index') }}" class="text-gray-600 hover:text-primary-600 dark:text-gray-400 dark:hover:text-white transition">Meus Prompts</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-primary-600 dark:text-gray-400 dark:hover:text-white transition">Entrar</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="text-gray-600 hover:text-primary-600 dark:text-gray-400 dark:hover:text-white transition">Cadastre-se</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-800 text-center text-gray-500 dark:text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} GPT PromptHub. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>
