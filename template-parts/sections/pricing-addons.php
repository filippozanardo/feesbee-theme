<?php

/**
 * Sezione pricing-addons — servizi a consumo oltre l'abbonamento (wallet).
 *
 * @var array<string, mixed> $args  title, text, items (list<array{title, text, price}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Servizi a consumo',
    'text' => 'Li paghi solo quando ti servono, con il credito del wallet (ricarica tramite Stripe).',
    'items' => [
        ['title' => 'Visura camerale', 'text' => 'Ordinaria, in PDF', 'price' => '[x,xx €]'],
        ['title' => 'Visura camerale storica', 'text' => 'Con le variazioni nel tempo', 'price' => '[x,xx €]'],
        ['title' => 'Bilancio aziendale', 'text' => 'Ultimo bilancio depositato', 'price' => '[x,xx €]'],
        ['title' => 'Migrazione dati', 'text' => 'Fatta a mano dal nostro team', 'price' => '[Gratis / x €]'],
    ],
], $args);
?>
<section class="mx-auto max-w-5xl px-6 py-20">
    <h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
    <p class="mt-3 text-stone-text"><?= esc_html((string) $p['text']) ?></p>
    <ul class="mt-8 divide-y divide-line rounded-2xl border border-line bg-white">
        <?php foreach ((array) $p['items'] as $item) : ?>
            <li class="flex flex-wrap items-center justify-between gap-4 p-5"><div><p class="font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></p><p class="text-sm text-muted"><?= esc_html((string) ($item['text'] ?? '')) ?></p></div><p class="font-semibold whitespace-nowrap"><?= esc_html((string) ($item['price'] ?? '')) ?></p></li>
        <?php endforeach; ?>
    </ul>
</section>
