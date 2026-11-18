<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gep extends Model
{
    protected $table = 'gep';
    protected $fillable = [
        'gyarto', 'tipus', 'kijelzo', 'memoria', 
        'merevlemez', 'videovezerlo', 'ar', 
        'processzorid', 'oprendszerid', 'db'
    ];
}