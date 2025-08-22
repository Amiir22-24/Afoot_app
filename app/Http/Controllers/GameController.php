<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use Illuminate\Http\Request;

class GameController extends Controller
{
    // Appliquer le middleware auth sauf pour index et show
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    // Liste tous les matchs
    public function index()
    {
        $games = Game::all();
        return view('game.index', compact('games'));
    }

    // Formulaire de création
    public function create()
    {
        $teams = Team::all();
        return view('game.create', compact('teams'));
    }

    // Stocke un nouveau match
    public function store(Request $request)
    {
        $validated = $request->validate([
            'home_team_id' => 'required|different:away_team_id',
            'away_team_id' => 'required',
            'match_date'   => 'required|date',
            'venue'        => 'nullable|string'
        ]);

        Game::create($validated);

        return redirect()->route('game.index')->with('success', 'Match ajouté avec succès');
    }

    // Affiche un match précis
    public function show(Game $game)
    {
        $game->load(['homeTeam', 'awayTeam', 'goals.player']);
        return view('game.show', compact('game'));
    }

    // Formulaire d'édition
    public function edit(Game $game)
    {
        $teams = Team::all();
        return view('game.edit', compact('game', 'teams'));
    }

    // Met à jour un match
    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'home_team_id' => 'required|different:away_team_id',
            'away_team_id' => 'required',
            'match_date'   => 'required|date',
            'venue'        => 'nullable|string'
        ]);

        $game->update($validated);

        return redirect()->route('game.index')->with('success', 'Match mis à jour avec succès');
    }

    // Supprime un match
    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->route('game.index')->with('success', 'Match supprimé avec succès');
    }
}