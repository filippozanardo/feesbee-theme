<?php

declare(strict_types=1);

namespace Feesbee\PostTypes;

/**
 * Novità del prodotto (changelog, roadmap). Archivio: /novita/.
 */
final class Novita extends PostType
{
    public const string NAME = 'novita';
    public const string SLUG = 'novita';
    public const string SINGULAR = 'Novità';
    public const string PLURAL = 'Novità';
    public const string GENDER = 'f';
    public const string ICON = 'dashicons-megaphone';

    protected function args(): array
    {
        return [
            'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions'],
        ];
    }
}
