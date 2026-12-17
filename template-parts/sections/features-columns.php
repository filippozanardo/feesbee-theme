<?php

/**
 * Sezione features-columns — tre colonne di solo testo numerate, senza schede. Sobria, per pagine dense.
 *
 * @var array<string, mixed> $args  title, items (list<array{title, text}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => '',
    'items' => [
        ['title' => 'Nessuna installazione', 'text' => 'Funziona nel browser, da computer, tablet o telefono.'],
        ['title' => 'Nessuna firma digitale', 'text' => 'Ti registri e puoi già fatturare.'],
        ['title' => 'Nessun vincolo', 'text' => 'Se non rinnovi, i tuoi documenti restano tuoi.'],
    ],
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-20">
    <?php if ($p['title'] !== '') : ?><h2 class="mb-10 max-w-3xl text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2><?php endif; ?>
    <div class="grid gap-10 border-t border-line pt-10 md:grid-cols-3">
        <?php foreach (array_values((array) $p['items']) as $i => $item) : ?>
            <div><p class="text-sm font-bold text-honey-700"><?= esc_html(sprintf('%02d', $i + 1)) ?></p><h3 class="mt-3 text-xl font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></h3><p class="mt-2 leading-relaxed text-stone-text"><?= esc_html((string) ($item['text'] ?? '')) ?></p></div>
        <?php endforeach; ?>
    </div>
</section>
