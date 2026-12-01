<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'level',
        'icon',
        'is_featured',
        'order',
    ];

    protected $casts = [
        'level' => 'integer',
        'is_featured' => 'boolean',
        'order' => 'integer',
    ];
}
