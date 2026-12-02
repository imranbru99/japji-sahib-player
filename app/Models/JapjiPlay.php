<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JapjiPlay extends Model
{
    protected $table = 'japji_plays';

    protected $fillable = ['reciter_name', 'heard_on', 'paused_pauri', 'finished', 'at_amrit_vela', 'source_name', 'note'];

    protected $casts = ['heard_on' => 'date', 'finished' => 'boolean', 'at_amrit_vela' => 'boolean'];
}
