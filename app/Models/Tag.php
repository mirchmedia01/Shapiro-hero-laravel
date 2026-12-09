<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'wp_id',
        'name',
        'slug',
    ];

    // Store slugs ASCII-safe: decode %XX and turn U+2010/U+2011 into a plain hyphen.
    public function setSlugAttribute(string $value): void
    {
        $this->attributes['slug'] = str_replace(["\u{2010}", "\u{2011}"], '-', rawurldecode($value));
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_tag');
    }
}
