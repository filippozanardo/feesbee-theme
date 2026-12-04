<?php

/**
 * Blocco feesbee/hero-invoice: legge i campi ACF e rende la sezione template-parts/sections/hero-invoice.php.
 * Campi vuoti = valori di default della sezione.
 *
 * @var array<string, mixed> $block
 * @var bool $is_preview
 */

declare(strict_types=1);

use Feesbee\Support\View;

$fields = array_filter(
    (array) get_fields(),
    static fn (mixed $value): bool => $value !== '' && $value !== null && $value !== false,
);
// I true_false spenti vanno passati comunque (false è un valore valido).
foreach (['show_demo'] as $toggle) {
    $raw = get_field($toggle);
    if ($raw !== null) {
        $fields[$toggle] = (bool) $raw;
    }
}

View::section('hero-invoice', [
    'badge' => $fields['badge'] ?? null,
    'title' => $fields['title'] ?? null,
    'text' => $fields['text'] ?? null,
    'cta' => $fields['cta'] ?? null,
    'show_demo' => $fields['show_demo'] ?? null,
    'note' => $fields['note'] ?? null,
]);
