<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name',
        'photo_path',
        'education',
        'achievements',
        'linkedin_url',
        'github_url',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'achievements' => 'array',
            'sort_order' => 'integer',
        ];
    }
}
