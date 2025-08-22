<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Team;

class Player extends Model
{
    protected $fillable = [
        'team_id',
        'name',
        'age',
        'position',
        'photo',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function goal()
    {
    return $this->hasMany(Goal::class);
    }
}