<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    protected $table = 'educations';

    protected $fillable = [
        'institution',
        'program',
        'start_year',
        'end_year',
        'is_current',
        'description',
    ];

    protected $casts = [
        'is_current' => 'boolean',
    ];
}
