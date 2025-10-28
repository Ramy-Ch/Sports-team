<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use Illuminate\Http\Request;

class AnnonceController extends Controller
{
    public function index()
    {
        return response()->json(Annonce::all(), 200);
    }

    public function show($id)
    {
        $annonce = Annonce::find($id);

        if (!$annonce) {
            return response()->json(['message' => 'Annonce non trouvée'], 404);
        }

        return response()->json($annonce, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string',
            'description' => 'required|string',
            'user_id' => 'required|exists:users,id',
        ]);

        $annonce = Annonce::create($request->all());

        return response()->json($annonce, 201);
    }

    public function update(Request $request, $id)
    {
        $annonce = Annonce::find($id);
        if (!$annonce) {
            return response()->json(['message' => 'Annonce non trouvée'], 404);
        }

        $annonce->update($request->all());
        return response()->json($annonce, 200);
    }

    public function destroy($id)
    {
        $annonce = Annonce::find($id);
        if (!$annonce) {
            return response()->json(['message' => 'Annonce non trouvée'], 404);
        }

        $annonce->delete();
        return response()->json(['message' => 'Annonce supprimée'], 200);
    }


    public function search(Request $request)
    {
        $query = $request->get('q');

        if (!$query) {
            return response()->json(['error' => 'Aucun mot-clé fourni'], 400);
        }

        
        $resultats = Annonce::search($query)
            ->paginate(10);

        
        \Log::info('Recherche Scout', [
            'query' => $query,
            'count' => $resultats->total(),
            'results' => $resultats->items()
        ]);

        return response()->json($resultats, 200);
    }
}
