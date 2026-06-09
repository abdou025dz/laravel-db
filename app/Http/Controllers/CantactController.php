<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;

class CantactController extends Controller
{
    // Affiche la vue principale du formulaire
    public function index()
    {
        return view('index');
    }

    // Gère la requête AJAX
    public function ajax(Request $request)
    {
        // Création du validateur manuellement
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3',
            'email' => 'required|email',
        ]);

        // Si la validation échoue, on retourne les erreurs en JSON avec le code 422
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Sinon -> Création du contact en BDD
        Contact::create($request->only('name', 'email'));

        // Retourner une réponse JSON de succès
        return response()->json([
            'message' => "Bonjour, " . $request->name . ", " . $request->email . " !"
        ]);
    }
}
