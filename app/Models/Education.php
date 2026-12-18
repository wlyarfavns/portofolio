<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'institution',
        'degree',
        'period',
        'gpa',
        'notes',
        'coursework',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'coursework' => 'array',
        ];
    }
}
