<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'company',
        'logo',
        'role',
        'kind',
        'period',
        'started_at',
        'ended_at',
        'summary',
        'contribution',
        'tech',
        'is_current',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'date',
            'ended_at' => 'date',
            'tech' => 'array',
            'is_current' => 'boolean',
        ];
    }
}
