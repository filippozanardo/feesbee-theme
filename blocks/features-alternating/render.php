<?php

/**
 * Blocco feesbee/features-alternating: legge i campi ACF e rende la sezione
 * template-parts/sections/features-alternating.php.
 * Nessuna riga = righe di esempio della sezione.
 *
 * @var array<string, mixed> $block
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Support\View;

$rows = get_field('rows');
$items = [];
foreach (is_array($rows) ? $rows : [] as $row) {
    if (!is_array($row) || trim((string) ($row['title'] ?? '')) === '') {
        continue;
    }
    $items[] = [
        'eyebrow' => (string) ($row['eyebrow'] ?? ''),
        'title' => (string) $row['title'],
        'text' => (string) ($row['text'] ?? ''),
        'link' => $row['link'] ?? null,
        'image' => (int) ($row['image'] ?? 0),
    ];
}

$imageFirst = get_field('image_first');

View::section('features-alternating', [
    'items' => $items !== [] ? $items : null,
    'image_first' => $imageFirst !== null ? (bool) $imageFirst : null,
    'is_preview' => (bool) $is_preview,
]);
