<?php

use App\Http\Controllers\PromptController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Rota principal - welcome para deslogados, prompts para logados
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('prompts.index');
    }
    return view('welcome');
})->name('welcome');

// Rotas de autenticação que precisam vir ANTES das rotas com parâmetros
Route::middleware(['web', 'auth'])->group(function () {
    // Rota de criação deve ser definida ANTES da rota show para evitar conflitos
    Route::get('/prompts/create', [PromptController::class, 'create'])->name('prompts.create');
});

// Rota de listagem de prompts - acesso apenas para autenticados
Route::get('/prompts', [PromptController::class, 'index'])
    ->middleware(['web', 'auth'])
    ->name('prompts.index');

// Rotas públicas para visualização de prompts
Route::middleware(['web'])->group(function () {
    // Rota para explorar prompts públicos
    Route::get('/explore', [PromptController::class, 'explore'])->name('prompts.explore');
    Route::get('/explore/search', [PromptController::class, 'search'])->name('prompts.search');
    
    // Rota para visualizar um prompt específico
    Route::get('/prompts/{prompt}', [PromptController::class, 'show'])->name('prompts.show');
});

// Outras rotas protegidas
Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/prompts', [PromptController::class, 'store'])->name('prompts.store');
    Route::get('/prompts/{prompt}/edit', [PromptController::class, 'edit'])->name('prompts.edit');
    Route::put('/prompts/{prompt}', [PromptController::class, 'update'])->name('prompts.update');
    Route::delete('/prompts/{prompt}', [PromptController::class, 'destroy'])->name('prompts.destroy');
    
    // Rota para favoritar prompts
    Route::post('/prompts/{prompt}/toggle-favorite', [PromptController::class, 'toggleFavorite'])
        ->name('prompts.toggle-favorite');
    
    // Rotas de perfil
    Route::get('/profile', [ProfileController::class, 'dashboard'])->name('profile.dashboard');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
