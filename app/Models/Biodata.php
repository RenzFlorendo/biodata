<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    protected $table = 'biodatas';

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'program',
        'phone',
        'email',
        'address',
        'date_of_birth',
        'gender',
        'nationality',
        'about',
        'photo_path'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];
}
