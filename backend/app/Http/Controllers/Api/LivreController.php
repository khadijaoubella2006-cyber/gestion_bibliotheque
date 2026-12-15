<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index()
    {
        $livres = Livre::select('id', 'titre', 'auteur', 'prix', 'quantite')->get();
        return response()->json($livres, 200);
    }

    public function show($id)
    {
        $livre = Livre::select('id', 'titre', 'auteur', 'prix', 'quantite')->find($id);
        if (!$livre) {
            return response()->json(['message' => 'Livre non trouvé'], 404);
        }
        return response()->json($livre, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|min:1',
            'auteur' => 'required|string|min:1',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
        ]);

        $livre = Livre::create($validated);

        return response()->json($livre->only(['id', 'titre', 'auteur', 'prix', 'quantite']), 201);
    }
}