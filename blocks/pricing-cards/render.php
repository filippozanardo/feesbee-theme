<?php

/**
 * Blocco feesbee/pricing-cards: legge i campi ACF e rende la sezione template-parts/sections/pricing-cards.php.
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
View::section('pricing-cards', [
    'title' => $fields['title'] ?? null,
    'text' => $fields['text'] ?? null,
    'heading' => get_field('heading_h1') ? 'h1' : 'h2',
    'includes_title' => $fields['includes_title'] ?? null,
    'includes' => preg_split('/\R/', (string) ($fields['includes'] ?? '')) ?: [],
    'note' => $fields['note'] ?? null,
]);
