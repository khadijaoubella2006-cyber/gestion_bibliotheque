<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    public function index()
    {
        $livres = Livre::all();
        return response()->json($livres, 200);
    }

    public function show($id)
    {
        $livre = Livre::find($id);
        if (!$livre) {
            return response()->json(['message' => 'Livre introuvable'], 404);
        }
        return response()->json($livre, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
        ]);

        $livre = Livre::create($validated);
        return response()->json($livre, 201);
    }

    public function update(Request $request, $id)
    {
        $livre = Livre::find($id);
        if (!$livre) {
            return response()->json(['message' => 'Livre introuvable'], 404);
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
        ]);

        $livre->update($validated);
        return response()->json($livre, 200);
    }

    public function partialUpdate(Request $request, $id)
    {
        $livre = Livre::find($id);
        if (!$livre) {
            return response()->json(['message' => 'Livre introuvable'], 404);
        }

        $validated = $request->validate([
            'titre' => 'sometimes|string|max:255',
            'auteur' => 'sometimes|string|max:255',
            'prix' => 'sometimes|numeric|min:0',
            'quantite' => 'sometimes|integer|min:0',
        ]);

        $livre->update($validated);
        return response()->json($livre, 200);
    }

    public function destroy($id)
    {
        $livre = Livre::find($id);
        if (!$livre) {
            return response()->json(['message' => 'Livre introuvable'], 404);
        }

        $livre->delete();
        return response()->json(['message' => 'Livre supprimé'], 200);
    }
}