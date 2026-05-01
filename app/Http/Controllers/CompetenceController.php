<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class CompetenceController extends Controller
{
    public function index()
    {
        $competences = Competence::all();
        return view('competences.liste', compact('competences'));
    }

    public function afficher(Competence $competence)
    {
        return view('competences.details', compact('competence'));
    }

    public function ajouter()
    {
        if (!Gate::allows('est-admin')) {
            abort(403);
        }
        return view('competences.ajouter');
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
            'niveau' => 'nullable|string|max:255',
        ]);

        $donnees = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('competences', 'public');
            $donnees['image'] = $path;
        }

        Competence::create($donnees);

        return redirect()->route('competences.index')->with('success', 'Compétence ajoutée avec succès !');
    }

    public function modifier(Competence $competence)
    {
        if (!Gate::allows('est-admin')) {
            abort(403);
        }
        return view('competences.modifier', compact('competence'));
    }

    public function mettreAJour(Request $request, Competence $competence)
    {
        if (!Gate::allows('est-admin')) {
            abort(403);
        }

        $request->validate([
            'libelle' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'nullable|string',
            'niveau' => 'nullable|string|max:255',
        ]);

        $donnees = $request->all();

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($competence->image) {
                Storage::disk('public')->delete($competence->image);
            }
            $path = $request->file('image')->store('competences', 'public');
            $donnees['image'] = $path;
        }

        $competence->update($donnees);

        return redirect()->route('competences.index')->with('success', 'Compétence mise à jour avec succès !');
    }

    public function supprimer(Competence $competence)
    {
        if (!Gate::allows('est-admin')) {
            abort(403);
        }

        if ($competence->image) {
            Storage::disk('public')->delete($competence->image);
        }

        $competence->delete();

        return redirect()->route('competences.index')->with('success', 'Compétence supprimée avec succès !');
    }
}
