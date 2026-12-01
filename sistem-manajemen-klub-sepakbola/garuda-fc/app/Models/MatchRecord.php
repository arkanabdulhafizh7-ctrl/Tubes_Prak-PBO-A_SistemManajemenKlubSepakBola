<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchRecord extends Model
{
    protected $table = 'matches';

    public $timestamps = false;

    protected $fillable = ['opponent', 'match_date', 'goals_for', 'goals_against'];
}
