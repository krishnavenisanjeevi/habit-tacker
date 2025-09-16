<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
     protected $fillable = [
        'date',
        'done'
    ];

       protected $hidden = [
        'created_at',
        'updated_at',
    ];

    // Cast `done` field to boolean
    protected $casts = [
        'done' => 'boolean',
    ];

    public $timestamps = true;
}
