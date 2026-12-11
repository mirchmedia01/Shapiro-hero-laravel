<?php

namespace App\Services;

use App\Models\Post;
use App\Support\SiteUrl;

class SeoService
{
    protected string $siteName = 'Adam L. Shapiro & Associates, P.C. – Personal Injury & Motorcycle Accident Lawyers in Queens & Forest Hills NYC';

    protected string $defaultImage = '/assets/media/branding/shapiro-logo.png';

    /**
     * Build SEO data for a static page.
     *
     * @param  array{breadcrumb?: string, main_entity?: string, webpage_type?: string, nodes?: array<int, array<string, mixed>>, service?: array{type: string, areas: array<int, string>}, faqs?: array<int, array{q: string, a: string}>}  $options
     * @return array<string, mixed>
     */
    public function forPage(string $title, string $description, ?string $canonicalUrl = null, ?string $image = null, array $options = []): array
    {
        $url = SiteUrl::page($canonicalUrl ?: url()->current());
        $canonical = str_ends_with($url, '/') ? $url : $url.'/';
        $ogImage = SiteUrl::asset($image ?: $this->defaultImage);
        $base = SiteUrl::base();
        $isHome = rtrim($canonical, '/') === $base;

        $breadcrumbItems = [[
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => $base.'/',
        ]];
        if (! $isHome) {
            $breadcrumbItems[] = [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $options['breadcrumb'] ?? $this->breadcrumbLabel($title),
                'item' => $canonical,
            ];
        }

        $webPage = [
            '@type' => $options['webpage_type'] ?? 'WebPage',
            '@id' => $canonical,
            'url' => $canonical,
            'name' => $title,
            'description' => $description,
            'isPartOf' => ['@id' => $base.'/#website'],
            'about' => ['@id' => $base.'/#organization'],
            'breadcrumb' => ['@id' => $canonical.'#breadcrumb'],
        ];

        if (! empty($options['main_entity'])) {
            $webPage['mainEntity'] = ['@id' => $options['main_entity']];
        }

        $graph = [
            $this->legalService($base),
            [
                '@type' => 'Organization',
                '@id' => $base.'/#brand',
                'name' => 'Shapiro the Hero',
                'alternateName' => 'Adam L. Shapiro & Associates, P.C.',
                'url' => $base.'/',
                'logo' => SiteUrl::asset('/assets/media/branding/shapiro-logo.png'),
                'sameAs' => $this->sameAs(),
            ],
            [
                '@type' => 'WebSite',
                '@id' => $base.'/#website',
                'url' => $base.'/',
                'name' => $this->siteName,
                'publisher' => ['@id' => $base.'/#organization'],
            ],
            $webPage,
            [
                '@type' => 'BreadcrumbList',
                '@id' => $canonical.'#breadcrumb',
                'itemListElement' => $breadcrumbItems,
            ],
        ];

        if (! empty($options['service'])) {
            $graph[] = [
                '@type' => 'Service',
                '@id' => $canonical.'#service',
                'serviceType' => $options['service']['type'],
                'provider' => ['@id' => $base.'/#organization'],
                'areaServed' => array_map(fn (string $area) => [
                    '@type' => $area === 'New York City' ? 'City' : 'AdministrativeArea',
                    'name' => $area,
                ], $options['service']['areas']),
                'url' => $canonical,
            ];
        }

        foreach ($options['nodes'] ?? [] as $node) {
            $graph[] = $node;
        }

        if (! empty($options['faqs'])) {
            $graph[] = [
                '@type' => 'FAQPage',
                '@id' => $canonical.'#faq',
                'mainEntity' => array_map(fn (array $faq) => [
                    '@type' => 'Question',
                    'name' => $faq['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
                ], array_values($options['faqs'])),
            ];
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $ogImage,
            'og_url' => $canonical,
            'og_type' => 'website',
            'og_site_name' => $this->siteName,
            'twitter_card' => 'summary_large_image',
            'schema_json' => json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
        ];
    }

    /**
     * The firm's own social profiles (the ones linked in the footer).
     *
     * @return array<int, string>
     */
    protected function sameAs(): array
    {
        return [
            'https://www.facebook.com/profile.php?id=61578257990343',
            'https://www.instagram.com/need_a_hero_call_shapiro',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function legalService(string $base): array
    {
        return [
            '@type' => 'LegalService',
            '@id' => $base.'/#organization',
            'name' => 'Adam L. Shapiro & Associates, P.C.',
            'alternateName' => 'Shapiro the Hero',
            'url' => $base.'/',
            'logo' => SiteUrl::asset('/assets/media/branding/shapiro-logo.png'),
            'telephone' => '+1-970-742-7476',
            'priceRange' => '$$$',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '70-20 Austin St, Suite 111',
                'addressLocality' => 'Forest Hills',
                'addressRegion' => 'NY',
                'postalCode' => '11375',
                'addressCountry' => 'US',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 40.7209,
                'longitude' => -73.8448,
            ],
            'openingHours' => 'Mo-Fr 08:00-19:00',
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens' => '08:00',
                    'closes' => '19:00',
                ],
            ],
            'areaServed' => [
                ['@type' => 'AdministrativeArea', 'name' => 'Queens'],
                ['@type' => 'City', 'name' => 'New York City'],
            ],
            'sameAs' => $this->sameAs(),
            'founder' => ['@id' => $base.'/about-us/#adam-shapiro'],
        ];
    }

    protected function breadcrumbLabel(string $title): string
    {
        return trim(explode('|', $title)[0]);
    }

    public function forPost(Post $post): array
    {
        // Always self-referencing www, regardless of any stored canonical host.
        $canonical = SiteUrl::base()."/blog/{$post->slug}/";
        $title = $post->meta_title ?: $post->title.' | Shapiro The Hero';
        $description = $post->meta_description ?: ($post->excerpt ?: substr(strip_tags($post->content), 0, 160));
        $ogImage = SiteUrl::asset($post->featured_image ?: $this->defaultImage);

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Article',
                    '@id' => $canonical.'#article',
                    'isPartOf' => ['@id' => $canonical],
                    'headline' => $post->title,
                    'datePublished' => $post->published_at ? $post->published_at->toIso8601String() : null,
                    'dateModified' => $post->updated_at ? $post->updated_at->toIso8601String() : null,
                    'mainEntityOfPage' => ['@id' => $canonical],
                    'author' => [
                        '@type' => 'Person',
                        'name' => $post->author_name ?: 'Adam L. Shapiro',
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'Adam L. Shapiro & Associates, P.C.',
                        'logo' => [
                            '@type' => 'ImageObject',
                            'url' => SiteUrl::asset('/assets/media/branding/shapiro-logo.png'),
                        ],
                    ],
                    'image' => [
                        '@type' => 'ImageObject',
                        'url' => $ogImage,
                    ],
                    'description' => $description,
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $canonical.'#breadcrumb',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Home',
                            'item' => SiteUrl::base().'/',
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => 'Blog',
                            'item' => SiteUrl::base().'/blog/',
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => $post->title,
                            'item' => $canonical,
                        ],
                    ],
                ],
            ],
        ];

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $ogImage,
            'og_url' => $canonical,
            'og_type' => 'article',
            'og_site_name' => $this->siteName,
            'twitter_card' => 'summary_large_image',
            'article_published_time' => $post->published_at ? $post->published_at->toIso8601String() : null,
            'schema_json' => json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
        ];
    }
}
