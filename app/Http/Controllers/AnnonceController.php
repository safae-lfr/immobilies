<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnnonceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Récupère tous les stagiaires depuis la table 'stagiaires'
        $annonces = DB::table('annonces')->get();

        // Retourne la vue 'stagiaires.index' avec les données
        return view('annonces.index', compact('annonces'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('annonces.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1️Validation des données
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string',
            'ville' => 'required|string|max:100',
            'superficie' => 'required|numeric|min:1',
            'etat' => 'required|in:Neuf,Ancien',
            'prix' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // validation image
        ]);

        try {
            // 2️Gestion de l'image
            $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('images/annonces', $imageName, 'public');
            }

            // 3️Création de l'annonce
            Annonce::create([
                'titre' => $request->titre,
                'description' => $request->description,
                'type' => $request->type,
                'ville' => $request->ville,
                'superficie' => $request->superficie,
                'etat' => $request->etat,
                'prix' => $request->prix,
                'image' => $imagePath, // chemin vers l'image
            ]);

            // 4️Redirection avec succès
            return redirect()->route('annonces.index')
                ->with('success', 'Annonce ajoutée avec succès !');
        } catch (\Exception $e) {
            // 5️ Redirection avec erreur
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'ajout de l\'annonce. Veuillez réessayer.');
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Annonce $annonce)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Annonce $annonce)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Annonce $annonce)
    {
        try {
            // 1️ Supprimer l'image si elle existe
            if ($annonce->image && file_exists(public_path($annonce->image))) {
                //public_path($annonce->image) renvoie quelque chose comme :C:\xampp\htdocs\monprojet\public\images\annonces\photo1.jpg
                unlink(public_path($annonce->image));
            }

            // 2️Supprimer l'annonce
            $annonce->delete();

            // 3️Redirection avec message succès
            return redirect()->route('annonces.index')
                ->with('success', 'Annonce supprimée avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de l\'annonce.');
        }
    }
}
