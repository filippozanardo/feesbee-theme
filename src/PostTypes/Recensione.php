<?php

declare(strict_types=1);

namespace Feesbee\PostTypes;

/**
 * Recensioni e testimonianze (reviews, testimonial-single, reviews-carousel).
 * SOLO recensioni reali (Trustpilot o con consenso del cliente).
 */
final class Recensione extends PostType
{
    public const string NAME = 'recensione';
    public const string SLUG = 'recensioni';
    public const string SINGULAR = 'Recensione';
    public const string PLURAL = 'Recensioni';
    public const string GENDER = 'f';
    public const string ICON = 'dashicons-star-filled';

    protected function args(): array
    {
        return [
            'public' => false,
            'show_ui' => true,
            'has_archive' => false,
            'supports' => ['title', 'editor', 'thumbnail'],
        ];
    }
}
