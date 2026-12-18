<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'kind',
        'role',
        'started_at',
        'ended_at',
        'summary',
        'problem',
        'solution',
        'impact',
        'tech',
        'repo_url',
        'demo_url',
        'cover',
        'gallery',
        'featured',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'date',
            'ended_at' => 'date',
            'impact' => 'array',
            'tech' => 'array',
            'gallery' => 'array',
            'featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getPeriodLabelAttribute(): string
    {
        if (! $this->started_at) {
            return 'Ongoing';
        }

        $start = $this->started_at->format('m.Y');
        $end = $this->ended_at ? $this->ended_at->format('m.Y') : 'Present';

        return "{$start} — {$end}";
    }
}
