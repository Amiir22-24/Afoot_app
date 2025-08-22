<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    // Affiche toutes les équipes
    public function index()
    {
        $teams = Team::withCount('players')->get();
        return view('team.index', compact('teams'));
    }

    // Formulaire de création
    public function create()
    {
        return view('team.create');
    }

    // Enregistrer une nouvelle équipe
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'founded' => 'nullable|digits:4|integer|min:1800|max:' . date('Y'),
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        Team::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'logo' => $logoPath,
            'founded' => $request->founded,
        ]);

        return redirect()->route('team.index')->with('success', 'Équipe ajoutée avec succès !');
    }

    // Afficher une équipe spécifique
    public function show(Team $team)
    {
        return view('team.show', compact('team'));
    }

    // Formulaire d'édition
    public function edit(Team $team)
    {
        return view('team.edit', compact('team'));
    }

    // Mettre à jour l'équipe
    public function update(Request $request, Team $team)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'founded' => 'nullable|digits:4|integer|min:1800|max:' . date('Y'),
        ]);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        } else {
            $logoPath = $team->logo;
        }

        $team->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'logo' => $logoPath,
            'founded' => $request->founded,
        ]);

        return redirect()->route('team.index')->with('success', 'Équipe mise à jour avec succès !');
    }

    // Supprimer une équipe
    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('team.index')->with('success', 'Équipe supprimée avec succès !');
    }
}