<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = 
    [
        'name', 
        'type', 
        'building', 
        'floor', 
        'description', 
        'photo', 
        'additional_photos'
    ];
}
