<?php

namespace App\Support;

class SectionRegistry
{
    public static function all(): array
    {
        return [
            'hero' => [
                'label' => 'Hero banner',
                'description' => 'Full-width headline banner with background media and calls to action.',
                'fields' => [
                    ['key' => 'title', 'label' => 'Headline', 'type' => 'text', 'translatable' => true],
                    ['key' => 'subtitle', 'label' => 'Subheadline', 'type' => 'textarea', 'translatable' => true],
                    ['key' => 'image', 'label' => 'Background image', 'type' => 'media'],
                    ['key' => 'video_url', 'label' => 'Background video URL', 'type' => 'text'],
                    ['key' => 'primary_label', 'label' => 'Primary button label', 'type' => 'text', 'translatable' => true],
                    ['key' => 'primary_url', 'label' => 'Primary button URL', 'type' => 'text'],
                    ['key' => 'secondary_label', 'label' => 'Secondary button label', 'type' => 'text', 'translatable' => true],
                    ['key' => 'secondary_url', 'label' => 'Secondary button URL', 'type' => 'text'],
                    ['key' => 'overlay', 'label' => 'Dark overlay', 'type' => 'checkbox'],
                ],
            ],
            'rich_text' => [
                'label' => 'Text content',
                'description' => 'A text block with an optional heading.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'body', 'label' => 'Body', 'type' => 'richtext', 'translatable' => true],
                ],
            ],
            'text_image' => [
                'label' => 'Text and image',
                'description' => 'Side-by-side text and image block.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'body', 'label' => 'Body', 'type' => 'richtext', 'translatable' => true],
                    ['key' => 'image', 'label' => 'Image', 'type' => 'media'],
                    ['key' => 'image_position', 'label' => 'Image position', 'type' => 'select', 'options' => ['left' => 'Left', 'right' => 'Right']],
                ],
            ],
            'stats' => [
                'label' => 'Statistics',
                'description' => 'Impact statistics presented as counters.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'items', 'label' => 'Statistics (one per line: Value | Label)', 'type' => 'lines', 'translatable' => true],
                ],
            ],
            'programme_cards' => [
                'label' => 'Programme cards',
                'description' => 'Featured environmental programme areas.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea', 'translatable' => true],
                    ['key' => 'limit', 'label' => 'Number of programmes', 'type' => 'number'],
                ],
            ],
            'project_cards' => [
                'label' => 'Project cards',
                'description' => 'Featured or latest environmental projects.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea', 'translatable' => true],
                    ['key' => 'limit', 'label' => 'Number of projects', 'type' => 'number'],
                ],
            ],
            'donation_appeal' => [
                'label' => 'Donation appeal',
                'description' => 'Call to action linked to a donation campaign.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'body', 'label' => 'Body', 'type' => 'textarea', 'translatable' => true],
                    ['key' => 'campaign_id', 'label' => 'Campaign', 'type' => 'select', 'options' => []],
                    ['key' => 'primary_label', 'label' => 'Button label', 'type' => 'text', 'translatable' => true],
                ],
            ],
            'testimonials' => [
                'label' => 'Testimonials',
                'description' => 'Quotes from beneficiaries, partners and volunteers.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'items', 'label' => 'Quotes (one per line: Name | Role | Quote)', 'type' => 'lines', 'translatable' => true],
                ],
            ],
            'team' => [
                'label' => 'Team members',
                'description' => 'Leadership and staff profiles.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'limit', 'label' => 'Number of members', 'type' => 'number'],
                ],
            ],
            'partners' => [
                'label' => 'Partner logos',
                'description' => 'Public partner and sponsor directory.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea', 'translatable' => true],
                ],
            ],
            'faq' => [
                'label' => 'Frequently asked questions',
                'description' => 'Expandable questions and answers.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'items', 'label' => 'Questions (one per line: Question | Answer)', 'type' => 'lines', 'translatable' => true],
                ],
            ],
            'downloads' => [
                'label' => 'Downloadable documents',
                'description' => 'Latest publications and reports.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea', 'translatable' => true],
                    ['key' => 'limit', 'label' => 'Number of documents', 'type' => 'number'],
                ],
            ],
            'contact_form' => [
                'label' => 'Contact form',
                'description' => 'Contact details and message form.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'body', 'label' => 'Introduction', 'type' => 'textarea', 'translatable' => true],
                ],
            ],
            'cta' => [
                'label' => 'Call to action',
                'description' => 'Bold banner prompting an action.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'body', 'label' => 'Body', 'type' => 'textarea', 'translatable' => true],
                    ['key' => 'primary_label', 'label' => 'Button label', 'type' => 'text', 'translatable' => true],
                    ['key' => 'primary_url', 'label' => 'Button URL', 'type' => 'text'],
                ],
            ],
            'gallery' => [
                'label' => 'Image gallery',
                'description' => 'Photo highlights from an album.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'album_id', 'label' => 'Album', 'type' => 'select', 'options' => []],
                    ['key' => 'limit', 'label' => 'Number of images', 'type' => 'number'],
                ],
            ],
            'latest_news' => [
                'label' => 'Latest news',
                'description' => 'Recently published articles and updates.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea', 'translatable' => true],
                    ['key' => 'limit', 'label' => 'Number of articles', 'type' => 'number'],
                ],
            ],
            'video' => [
                'label' => 'Video section',
                'description' => 'Embedded external video.',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Heading', 'type' => 'text', 'translatable' => true],
                    ['key' => 'video_url', 'label' => 'Video URL', 'type' => 'text'],
                    ['key' => 'caption', 'label' => 'Caption', 'type' => 'text', 'translatable' => true],
                ],
            ],
        ];
    }

    public static function types(): array
    {
        return array_map(fn ($definition) => [
            'type' => $definition['type'] ?? null,
        ], static::all());
    }

    public static function keys(): array
    {
        return array_keys(static::all());
    }

    public static function has(string $type): bool
    {
        return array_key_exists($type, static::all());
    }

    public static function definition(string $type): ?array
    {
        return static::all()[$type] ?? null;
    }

    public static function fields(string $type): array
    {
        return static::definition($type)['fields'] ?? [];
    }

    public static function label(string $type): string
    {
        return static::definition($type)['label'] ?? ucfirst(str_replace('_', ' ', $type));
    }

    public static function sanitize(string $type, array $content): array
    {
        $fields = collect(static::fields($type))->keyBy('key');
        $clean = [];

        foreach ($content as $key => $value) {
            $field = $fields->get($key);

            if (! $field) {
                continue;
            }

            $translatable = (bool) ($field['translatable'] ?? false);
            $fieldType = $field['type'] ?? 'text';

            if ($translatable) {
                $clean[$key] = static::sanitizeLocalized($value, $fieldType);
            } else {
                $clean[$key] = static::sanitizeScalar($value, $fieldType);
            }
        }

        return $clean;
    }

    protected static function sanitizeLocalized(mixed $value, string $type): array
    {
        $values = is_array($value) ? $value : ['en' => $value];
        $clean = [];

        foreach (['en', 'sw'] as $locale) {
            $clean[$locale] = static::sanitizeScalar($values[$locale] ?? null, $type);
        }

        return $clean;
    }

    protected static function sanitizeScalar(mixed $value, string $type): mixed
    {
        return match ($type) {
            'checkbox' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'number' => $value === null || $value === '' ? null : (int) $value,
            'lines' => is_array($value) ? array_values(array_filter(array_map('strval', $value), 'strlen')) : [],
            'media' => is_string($value) ? strip_tags($value) : null,
            default => is_array($value) ? null : ($value === null ? null : strip_tags((string) $value, '<p><br><strong><em><ul><ol><li><a><h2><h3><h4><blockquote>')),
        };
    }

    public static function definitionsForAdmin(): array
    {
        return collect(static::all())->map(fn ($definition, $type) => [
            'type' => $type,
            'label' => $definition['label'],
            'description' => $definition['description'],
            'fields' => $definition['fields'],
        ])->values()->all();
    }
}
