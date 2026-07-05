<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryEntry extends Model
{
    protected $fillable = 
    [
        'year', 
        'title', 
        'content', 
        'photo'
    ];
}
