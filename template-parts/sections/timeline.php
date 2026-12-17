<?php

/**
 * Sezione timeline — la storia di Feesbee in tappe. Il bordo passa da miele a scuro a grigio.
 *
 * @var array<string, mixed> $args  title, items (list<array{year, title, text}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'La nostra storia',
    'items' => [
        ['year' => '[Anno]', 'title' => "[Tappa: l'idea]", 'text' => '[Perché è nato Feesbee.]'],
        ['year' => '[Anno]', 'title' => '[Tappa: il lancio]', 'text' => '[I primi clienti.]'],
        ['year' => '2026', 'title' => '[Tappa: oggi]', 'text' => '[Dove siamo e cosa arriva.]'],
    ],
], $args);
$items = array_values((array) $p['items']);
$borders = ['border-honey-500', 'border-ink', 'border-line'];
?>
<section class="mx-auto max-w-5xl px-6 py-24">
    <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <ol class="mt-12 grid gap-8 md:grid-cols-3">
        <?php foreach ($items as $i => $item) : ?>
            <li class="<?= esc_attr('border-t-4 pt-5 ' . ($i === count($items) - 1 ? 'border-line' : $borders[min($i, 1)])) ?>"><p class="text-sm font-semibold text-muted"><?= esc_html((string) ($item['year'] ?? '')) ?></p><h3 class="mt-2 text-xl font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></h3><p class="mt-2 text-stone-text"><?= esc_html((string) ($item['text'] ?? '')) ?></p></li>
        <?php endforeach; ?>
    </ol>
</section>
