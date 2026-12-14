<?php

/**
 * Blocco feesbee/content-split: legge i campi ACF e rende la sezione template-parts/sections/content-split.php.
 * Campi vuoti = valori di default della sezione.
 *
 * @var array<string, mixed> $block
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Support\View;

$fields = array_filter(
    (array) get_fields(),
    static fn (mixed $value): bool => $value !== '' && $value !== null && $value !== false && $value !== [],
);
$items = preg_split('/\R/', (string) ($fields['items'] ?? '')) ?: [];

View::section('content-split', [
    'eyebrow' => $fields['eyebrow'] ?? null,
    'title' => $fields['title'] ?? null,
    'text' => $fields['text'] ?? (isset($fields['title']) ? '' : null),
    'items' => $items,
    'link' => $fields['link'] ?? null,
    'link_style' => $fields['link_style'] ?? null,
    'image' => isset($fields['image']) ? (int) $fields['image'] : null,
    'image_first' => (bool) get_field('image_first'),
    'background' => $fields['background'] ?? null,
    'is_preview' => (bool) $is_preview,
]);
