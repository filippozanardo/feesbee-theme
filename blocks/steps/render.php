<?php

/**
 * Blocco feesbee/steps: legge i campi ACF e rende la sezione template-parts/sections/steps.php.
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
$steps = [];
foreach ((array) ($fields['steps'] ?? []) as $step) {
    if (is_array($step) && trim((string) ($step['title'] ?? '')) !== '') {
        $steps[] = ['title' => (string) $step['title'], 'text' => (string) ($step['text'] ?? '')];
    }
}

View::section('steps', [
    'eyebrow' => $fields['eyebrow'] ?? ($steps !== [] ? '' : null),
    'title' => $fields['title'] ?? null,
    'steps' => $steps !== [] ? $steps : null,
]);
