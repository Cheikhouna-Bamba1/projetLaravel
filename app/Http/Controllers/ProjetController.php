<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class ProjetController extends Controller
{
    public function index()
    {
        $projets = Projet::all();
        return view('projets.liste', compact('projets'));
    }

    public function afficher(Projet $projet)
    {
        return view('projets.details', compact('projet'));
    }

    public function ajouter()
    {
        if (!Gate::allows('est-admin')) {
            abort(403);
        }
        return view('projets.ajouter');
    }

    public function enregistrer(Request $request)
    {
        if (!Gate::allows('est-admin')) {
            abort(403);
        }

        $request->validate([
            'libelle' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'nullable|string',
            'lien' => 'nullable|url|max:255',
        ]);

        $donnees = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projets', 'public');
            $donnees['image'] = $path;
        }

        Projet::create($donnees);

        return redirect()->route('projets.index')->with('success', 'Projet ajouté avec succès !');
    }

    public function modifier(Projet $projet)
    {
        if (!Gate::allows('est-admin')) {
            abort(403);
        }
        return view('projets.modifier', compact('projet'));
    }

    public function mettreAJour(Request $request, Projet $projet)
    {
        if (!Gate::allows('est-admin')) {
            abort(403);
        }

        $request->validate([
            'libelle' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'nullable|string',
            'lien' => 'nullable|url|max:255',
        ]);

        $donnees = $request->all();

        if ($request->hasFile('image')) {
            if ($projet->image) {
                Storage::disk('public')->delete($projet->image);
            }
            $path = $request->file('image')->store('projets', 'public');
            $donnees['image'] = $path;
        }

        $projet->update($donnees);

        return redirect()->route('projets.index')->with('success', 'Projet mis à jour avec succès !');
    }

    public function supprimer(Projet $projet)
    {
        if (!Gate::allows('est-admin')) {
            abort(403);
        }

        if ($projet->image) {
            Storage::disk('public')->delete($projet->image);
        }

        $projet->delete();

        return redirect()->route('projets.index')->with('success', 'Projet supprimé avec succès !');
    }
}
