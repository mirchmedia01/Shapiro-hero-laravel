<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    use HasFactory;

    public const UTM_FIELDS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];

    protected $fillable = [
        'name',
        'phone',
        'email',
        'message',
        'case_type',
        'ip_address',
        'user_agent',
        'is_read',
        ...self::UTM_FIELDS,
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
