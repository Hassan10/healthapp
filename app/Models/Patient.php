<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    //
    //use HasFactory;

    protected $fillable = [
        'name',
        'age',
        'gender',
        'diagnosis',
        'hospital',
    ];
    
}
