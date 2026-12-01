<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioEducation extends Model
{
    use HasFactory;

    protected $table = 'portfolio_educations';

    protected $fillable = [
        'degree',
        'institution',
        'period',
        'grade',
        'icon',
        'points',
        'order',
    ];

    protected $casts = [
        'points' => 'array',
        'order' => 'integer',
    ];
}
