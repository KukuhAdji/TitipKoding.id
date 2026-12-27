<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'description',
        'examples',
        'wa_message',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'examples' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
