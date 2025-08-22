<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    protected $fillable = [
        'game_id',
        'player_id',
        'team_id',
        'minute',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class, 'match_id');
    }

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function team()
    {
    return $this->player->team();
    }

}
