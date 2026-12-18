<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'handle',
        'role',
        'graduation_label',
        'avatar',
        'summary',
        'city',
        'email',
        'phone',
        'domain',
        'whatsapp_url',
        'availability_status',
        'is_available',
        'verified',
        'resume_pdf',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'verified' => 'boolean',
        ];
    }
}
