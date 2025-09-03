<?php

namespace App\Http\Controllers;

use App\Models\Prompt;
use App\Helpers\ColorHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PromptController extends Controller
{
    /**
     * Constructor - add auth middleware to protected routes
     */
    public function __construct()
    {
        // Middleware já é aplicado nas rotas no arquivo web.php
    }

    public function index(Request $request)
    {
        $query = Prompt::latest();
        
        // Filtra para mostrar apenas os prompts do usuário atual se autenticado
        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            // Para usuários não autenticados, apenas mostrar prompts sem usuário associado
            $query->whereNull('user_id');
        }
        
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('favorites')) {
            $query->where('is_favorite', true);
        }

        $prompts = $query->get();
        $categories = Prompt::when(Auth::check(), function($query) {
                return $query->where('user_id', Auth::id());
            })
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->sort()
            ->values();

        return view('prompts.index', compact('prompts', 'categories'));
    }

    public function create()
    {
        return view('prompts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'category' => 'nullable|max:255',
            'description' => 'nullable',
            'is_public' => 'boolean'
        ]);
        
        // Adiciona o ID do usuário atual aos dados validados
        $validated['user_id'] = Auth::id();

        Prompt::create($validated);

        return redirect()->route('prompts.index')
            ->with('success', 'Prompt criado com sucesso.');
    }

    public function show(Prompt $prompt)
    {
        // Verifica se o prompt é público ou pertence ao usuário atual
        if (!$prompt->is_public && $prompt->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado. Este prompt é privado.');
        }
        
        return view('prompts.show', compact('prompt'));
    }

    public function edit(Prompt $prompt)
    {
        // Verifica se o prompt pertence ao usuário atual
        if ($prompt->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado.');
        }
        
        return view('prompts.edit', compact('prompt'));
    }

    public function update(Request $request, Prompt $prompt)
    {
        // Verifica se o prompt pertence ao usuário atual
        if ($prompt->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado.');
        }
        
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'category' => 'nullable|max:255',
            'description' => 'nullable',
            'is_public' => 'boolean'
        ]);

        $prompt->update($validated);

        return redirect()->route('prompts.index')
            ->with('success', 'Prompt atualizado com sucesso.');
    }

    public function destroy(Prompt $prompt)
    {
        // Verifica se o prompt pertence ao usuário atual
        if ($prompt->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado.');
        }
        
        $prompt->delete();

        return redirect()->route('prompts.index')
            ->with('success', 'Prompt excluído com sucesso.');
    }

    public function toggleFavorite(Prompt $prompt)
    {
        // Verifica se o prompt pertence ao usuário atual
        if ($prompt->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado.');
        }
        
        $prompt->is_favorite = !$prompt->is_favorite;
        $prompt->save();

        return back();
    }
    
    /**
     * Exibe os prompts públicos para exploração
     */
    public function explore(Request $request)
    {
        $categories = Prompt::whereNotNull('category')
            ->where('is_public', true)
            ->distinct()
            ->pluck('category')
            ->sort()
            ->values();
        
        // Obter prompts públicos ordenados por data de criação
        $prompts = Prompt::where('is_public', true)->latest();
        
        // Filtrar por categoria se especificada
        if ($request->filled('category')) {
            $prompts->where('category', $request->category);
        }
        
        $prompts = $prompts->paginate(12);
        
        return view('prompts.explore', compact('prompts', 'categories'));
    }
    
    /**
     * Pesquisa prompts públicos
     */
    public function search(Request $request)
    {
        $search = $request->input('q');
        $category = $request->input('category');
        
        $query = Prompt::where('is_public', true);
        
        // Pesquisar por título, descrição ou conteúdo
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        // Filtrar por categoria
        if ($category) {
            $query->where('category', $category);
        }
        
        $prompts = $query->latest()->paginate(12);
        
        $categories = Prompt::where('is_public', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->sort()
            ->values();
        
        return view('prompts.explore', compact('prompts', 'categories', 'search', 'category'));
    }
}
