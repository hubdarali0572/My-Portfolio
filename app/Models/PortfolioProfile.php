<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'initials',
        'role',
        'short_role',
        'availability',
        'experience_years',
        'projects_count',
        'clients_count',
        'satisfaction_rate',
        'location',
        'timezone',
        'email',
        'phone',
        'whatsapp',
        'cv_url',
        'github_url',
        'linkedin_url',
        'twitter_url',
        'bio_short',
        'about_narrative',
        'goals',
        'interests',
        'avatar_image',
    ];

    protected $casts = [
        'goals' => 'array',
        'interests' => 'array',
    ];
}
