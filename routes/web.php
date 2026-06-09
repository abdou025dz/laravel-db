<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

// 1. Root route
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. Existing resource
Route::resource('articles', ArticleController::class);

// 3. Simulators
Route::get('/login-admin', function () {
    session(['role' => 'admin']);
    return redirect('/admin');
});

Route::get('/login-etudiant', function () {
    session(['role' => 'etudiant']);
    return redirect('/etudiant');
});

Route::get('/logout', function () {
    session()->forget('role');
    return redirect('/');
});

// 4. Protected views
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin', function () {
        return "<h3>Tableau de bord d'administration</h3><p>Bienvenue, Admin!</p><a href='/logout'>Déconnexion</a>";
    });
});

Route::middleware(['role:etudiant'])->group(function () {
    Route::get('/etudiant', function () {
        return "<h3>Espace Étudiant</h3><p>Bienvenue à votre espace scolaire!</p><a href='/logout'>Déconnexion</a>";
    });
});
