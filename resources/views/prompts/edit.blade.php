@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center space-x-3">
            <a href="{{ route('prompts.index') }}" class="p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Editar Prompt</h1>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-8 border border-gray-100 dark:border-gray-700">
        <form action="{{ route('prompts.update', $prompt) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Título</label>
                <input type="text" name="title" id="title" required
                    class="mt-1 block w-full rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50 px-4 py-2.5 text-gray-900 dark:text-white"
                    value="{{ old('title', $prompt->title) }}"
                    placeholder="Digite o título do prompt...">
                @error('title')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Categoria (opcional)</label>
                <input type="text" name="category" id="category"
                    class="mt-1 block w-full rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50 px-4 py-2.5 text-gray-900 dark:text-white"
                    value="{{ old('category', $prompt->category) }}"
                    placeholder="Adicione uma categoria para organizar seus prompts...">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descrição (opcional)</label>
                <textarea name="description" id="description" rows="3"
                    class="mt-1 block w-full rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50 px-4 py-2.5 text-gray-900 dark:text-white"
                    placeholder="Uma breve descrição do uso e objetivo deste prompt...">{{ old('description', $prompt->description) }}</textarea>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Visibilidade</label>
                <div class="flex items-center space-x-6">
                    <div class="flex items-center">
                        <input type="radio" name="is_public" id="private" value="0" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 dark:border-gray-600 dark:bg-gray-700" {{ old('is_public', $prompt->is_public) ? '' : 'checked' }}>
                        <label for="private" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                            <div class="flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <span>Privado</span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Somente você pode ver e editar este prompt</p>
                        </label>
                    </div>
                    <div class="flex items-center">
                        <input type="radio" name="is_public" id="public" value="1" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 dark:border-gray-600 dark:bg-gray-700" {{ old('is_public', $prompt->is_public) ? 'checked' : '' }}>
                        <label for="public" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                            <div class="flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                </svg>
                                <span>Público</span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Qualquer pessoa pode ver e usar este prompt</p>
                        </label>
                    </div>
                </div>
            </div>

            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Conteúdo do Prompt</label>
                <textarea name="content" id="content" rows="8" required
                    class="mt-1 block w-full rounded-lg font-mono bg-gray-50 dark:bg-gray-700/50 border border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-500 focus:ring-opacity-50 px-4 py-2.5 text-gray-900 dark:text-white"
                    placeholder="Digite aqui o conteúdo do seu prompt...">{{ old('content', $prompt->content) }}</textarea>
                @error('content')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end items-center space-x-4 pt-4 border-t border-gray-200 dark:border-gray-700 mt-4">
                <a href="{{ route('prompts.index') }}" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                    Cancelar
                </a>
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-6 rounded-lg shadow-sm transition-all hover:shadow transform hover:-translate-y-0.5">
                    Atualizar Prompt
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
