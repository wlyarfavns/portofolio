<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'issuer',
        'issuer_logo',
        'category',
        'issue_date',
        'expiry_date',
        'credential_id',
        'credential_url',
        'image',
        'pdf',
        'skills',
        'description',
        'featured',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'expiry_date' => 'date',
            'skills' => 'array',
            'featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date !== null && $this->expiry_date->isPast();
    }

    public function getIssuerInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->issuer)) ?: [];
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }

        return $initials ?: 'CR';
    }
}
