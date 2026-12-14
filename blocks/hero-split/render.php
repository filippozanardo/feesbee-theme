<?php

/**
 * Blocco feesbee/hero-split: legge i campi ACF e rende la sezione template-parts/sections/hero-split.php.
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
$breadcrumb = get_field('breadcrumb');

View::section('hero-split', [
    'eyebrow' => $fields['eyebrow'] ?? null,
    'title' => $fields['title'] ?? null,
    'text' => $fields['text'] ?? null,
    'primary' => $fields['primary'] ?? null,
    'secondary' => $fields['secondary'] ?? null,
    'note' => $fields['note'] ?? null,
    'breadcrumb' => $breadcrumb !== null ? (bool) $breadcrumb : null,
    'image' => isset($fields['image']) ? (int) $fields['image'] : null,
    'is_preview' => (bool) $is_preview,
]);
