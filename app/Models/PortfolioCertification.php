<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortfolioCertification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'issuer',
        'issue_year',
        'credential_id',
        'credential_url',
        'icon',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];
}
