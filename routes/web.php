<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CantactController;

// Route pour afficher l'index (Le formulaire)
Route::get('/', [CantactController::class, 'index']);

// Route POST appelée par le script AJAX pour le traitement des données
Route::post('/traitement', [CantactController::class, 'ajax']);
