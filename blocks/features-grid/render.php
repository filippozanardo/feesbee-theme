<?php

/**
 * Blocco feesbee/features-grid: legge i campi ACF e rende la sezione template-parts/sections/features-grid.php.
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
$cards = [];
foreach ((array) ($fields['cards'] ?? []) as $card) {
    if (is_array($card) && trim((string) ($card['title'] ?? '')) !== '') {
        $cards[] = [
            'icon' => (string) ($card['icon'] ?? ''),
            'title' => (string) $card['title'],
            'text' => (string) ($card['text'] ?? ''),
            'link' => $card['link'] ?? null,
        ];
    }
}
// Titolo vuoto = nessuna intestazione (utile per griglie una sotto l'altra), ma solo se ci sono schede.
$title = $fields['title'] ?? ($cards !== [] ? '' : null);

View::section('features-grid', [
    'eyebrow' => $fields['eyebrow'] ?? null,
    'title' => $title,
    'text' => $fields['text'] ?? null,
    'link' => $fields['link'] ?? null,
    'columns' => isset($fields['columns']) ? (int) $fields['columns'] : null,
    'background' => $fields['background'] ?? null,
    'cards' => $cards !== [] ? $cards : null,
]);
