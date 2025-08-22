<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;
use App\Models\Team;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
    $teamId = $request->team_id;
    $players = Player::where('team_id', $teamId)->get();
    return view('player.index', compact('players'));
    }

    public function create()
    {
       // Récupère toutes les équipes
        $teams = Team::all();

        // Envoie $teams à la vue
        return view('player.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:15|max:50',
            'position' => 'required|string|max:100',
            'team_id' => 'required|exists:teams,id', // ⚡ important
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
        $validated['photo'] = $request->file('photo')->store('players', 'public');
    }

        Player::create($validated);

        return redirect()->route('player.index')->with('success', 'Joueur ajouté avec succès !');
    }

    public function destroy($id)
    {
        $player = Player::findOrFail($id);
        $player->delete();

        return redirect()->route('player.index')
                         ->with('success', 'Le joueur a été supprimé avec succès.');
    }

    public function show(Player $player)
    {
        return view('player.show', compact('player'));
    }

    /**
     * Afficher le formulaire d’édition d’un joueur
     */
    public function edit(Player $player)
    {
        $teams = Team::all(); // on récupère toutes les équipes
        return view('player.edit', compact('player', 'teams'));
    }
    /**
     * Mettre à jour les infos d’un joueur
     */
    public function update(Request $request, Player $player)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:100',
            'number' => 'nullable|integer',
        ]);

        $player->update($validated);

        return redirect()->route('player.show', $player)->with('success', 'Joueur mis à jour avec succès');
    }

}