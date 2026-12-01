<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayerRecord extends Model
{
    protected $table = 'players';

    public $timestamps = false;

    protected $fillable = ['name', 'age', 'position', 'shirt_number', 'base_salary'];
}
