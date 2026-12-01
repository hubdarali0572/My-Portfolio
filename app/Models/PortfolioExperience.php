<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioExperience extends Model
{
    use HasFactory;

    protected $fillable = [
        'role',
        'company',
        'period',
        'location',
        'responsibilities',
        'achievements',
        'is_current',
        'order',
    ];

    protected $casts = [
        'responsibilities' => 'array',
        'achievements' => 'array',
        'is_current' => 'boolean',
        'order' => 'integer',
    ];
}
