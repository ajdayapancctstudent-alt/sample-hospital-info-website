<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Directory extends Model
{
    protected $table = 'directory';
    protected $fillable = 
    [
        'department', 
        'building', 
        'floor', 
        'room_number', 
        'nurse_station'
    ];
}
