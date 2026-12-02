<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgileCard extends Model
{
    protected $table = 'agile_cards';

    protected $fillable = ['story', 'column', 'points', 'ready'];

    protected $casts = ['ready' => 'boolean'];
}
