<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = 
    [
        'name', 
        'icon', 
        'short_desc', 
        'full_desc', 
        'photo', 
        'additional_photos'
    ];
}
