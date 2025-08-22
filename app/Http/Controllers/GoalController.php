<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Game;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    /**
     * Afficher tous les buts d’un match
     */
    public function index(Game $game)
    {
        // Charger les buts avec les joueurs et équipes
        $goals = Goal::with('player.team')
            ->where('match_id', $game->id) // ⚠️ match_id car tu m’avais dit que ta colonne s’appelle ainsi
            ->orderBy('minute')
            ->get();

        return view('goal.index', compact('game', 'goals'));
    }

    /**
     * Afficher le formulaire d’ajout d’un but
     */
public function create(Game $game)
{
     // Charger les équipes ET leurs joueurs respectifs
    $game->load('homeTeam.players', 'awayTeam.players');

    // Les vérifications et le reste de votre code
    if (!$game->homeTeam || !$game->awayTeam) {
        return redirect()->back()->with('error', 'Une des équipes pour ce match est introuvable.');
    }
    
    // Le reste du code ne changera pas
    $homePlayers = $game->homeTeam->players;
    $awayPlayers = $game->awayTeam->players;
    
    $players = $homePlayers->merge($awayPlayers);

    return view('goal.create', compact('game', 'players'));
}

    /**
     * Enregistrer un but
     */
    public function store(Request $request, Game $game)
    {
        $request->validate([
            'player_id' => 'required|exists:players,id',
            'minute' => 'required|integer|min:1|max:120',
        ]);

        Goal::create([
            'game_id' => $game->id,  // ⚠️ match_id au lieu de game_id
            'player_id' => $request->player_id,
            'minute' => $request->minute,
        ]);

        return redirect()->route('goal.index', $game)->with('success', 'But ajouté avec succès !');
    }

    /**
     * Supprimer un but
     */
    public function destroy(Game $game, Goal $goal)
    {
        $goal->delete();

        return redirect()->route('goal.index', $game)->with('success', 'But supprimé avec succès !');
    }
}