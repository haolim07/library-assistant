<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'url',
        'access_type',
        'available_content',
        'how_to_access',
        'how_to_search',
        'access_requirements',
    ];
}


