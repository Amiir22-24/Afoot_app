<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Player;

class Team extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'founded',
    ];

    public function players() {
        return $this->hasMany(Player::class, 'team_id');
    }

    public function goals()
    {
    return $this->hasManyThrough(Goal::class, Player::class);
    }
}
