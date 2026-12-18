<?php

/**
 * Sezione comparison-cards — due schede: "fai da te" contro "con Feesbee".
 *
 * @var array<string, mixed> $args  title, left_title, left_items, right_title, right_items
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => "Perché *non basta* il portale gratuito dell'Agenzia delle Entrate?",
    'left_title' => 'Fai da te',
    'left_items' => "Ricompili i dati del cliente ogni volta\nNessuna vista su incassi e scadenze\nLe tasse le calcoli a parte\nPreventivi e DDT in un altro programma",
    'right_title' => 'Con Feesbee',
    'right_items' => "Anagrafiche e catalogo salvati\nDashboard, scadenze e report\nPrevisione delle imposte inclusa\nTutti i documenti in un posto",
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <h2 class="max-w-3xl text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-12 grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl border border-line bg-sand p-8">
            <h3 class="text-xl font-bold text-stone-text"><?= esc_html((string) $p['left_title']) ?></h3>
            <ul class="mt-5 space-y-3 text-stone-text">
                <?php foreach (View::lines($p['left_items']) as $item) : ?><li class="flex gap-3"><span aria-hidden="true">—</span><?= esc_html($item) ?></li><?php endforeach; ?>
            </ul>
        </div>
        <div class="rounded-2xl border-2 border-ink bg-white p-8">
            <h3 class="text-xl font-bold"><?= esc_html((string) $p['right_title']) ?></h3>
            <ul class="mt-5 space-y-3">
                <?php foreach (View::lines($p['right_items']) as $item) : ?><li class="flex gap-3"><?= View::check() ?><?= esc_html($item) ?></li><?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
