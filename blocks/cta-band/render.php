<?php

/**
 * Blocco feesbee/cta-band: legge i campi ACF e rende la sezione template-parts/sections/cta-band.php.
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

View::section('cta-band', [
    'title' => $fields['title'] ?? null,
    'text' => $fields['text'] ?? null,
    'primary' => $fields['primary'] ?? null,
    'secondary' => $fields['secondary'] ?? null,
]);
