<?php

namespace App\Models;

use App\Support\SiteUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'wp_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'featured_image_alt',
        'author_name',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'seo_metadata',
        'is_published',
        'published_at',
        'views_count',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'seo_metadata' => 'array',
        'views_count' => 'integer',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'post_category');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->whereNotNull('published_at')->orderBy('published_at', 'desc');
    }

    public function getContentAttribute(?string $value): ?string
    {
        if (! $value) {
            return $value;
        }

        $replacement = '<a href="https://www.shapirothehero.com" target="_blank" rel="noopener noreferrer" class="blog-site-url">https://www.shapirothehero.com</a>';

        $value = preg_replace(
            '/<a\s+href="[^"]*(?:\/|\/\?utm_source=[^"]*)">\s*(?:<span[^>]*>)?\/(?:<\/span>)?\s*<\/a>/i',
            $replacement,
            $value
        );

        // Strip chatgpt tracking params from internal links, then force www on links and images.
        $value = preg_replace('#(https?://(?:www\.)?shapirothehero\.com/?)\?utm_source=chatgpt\.com#i', '$1', $value);

        $value = $this->legacyImages($value);

        return SiteUrl::webp(SiteUrl::www($value));
    }

    // Old WordPress upload URLs 301 to the home page; point each straight at the final local file (SH-F11).
    protected function legacyImages(string $html): string
    {
        if (stripos($html, 'wp-content/uploads') === false) {
            return $html;
        }

        static $map = null;
        $map ??= json_decode((string) @file_get_contents(database_path('data/legacy_blog_images.json')), true) ?: [];
        $target = $map[$this->attributes['slug'] ?? ''] ?? null;

        if (! $target) {
            return $html;
        }

        return preg_replace_callback('#<img\b[^>]*>#i', function (array $m) use ($target) {
            if (stripos($m[0], 'wp-content/uploads') === false) {
                return $m[0];
            }
            $tag = preg_replace('#\s(?:srcset|sizes)="[^"]*"#i', '', $m[0]);

            return preg_replace('#\ssrc="[^"]*"#i', ' src="'.$target.'"', $tag);
        }, $html);
    }

    public function getFeaturedImageAttribute(?string $value): ?string
    {
        return SiteUrl::webp($value);
    }

    public function getCanonicalUrlAttribute(?string $value): ?string
    {
        return SiteUrl::www($value);
    }

    public function getEstimatedReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->content));

        return max(1, (int) ceil($words / 200));
    }
}
