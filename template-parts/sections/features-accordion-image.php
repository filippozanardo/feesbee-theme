<?php

/**
 * Sezione features-accordion-image — fisarmonica di funzioni a sinistra, immagine a destra.
 *
 * @var array<string, mixed> $args  title, items (list<array{title, text}>), image
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Fatture passive, senza pensarci',
    'items' => [
        ['title' => 'Ricezione automatica', 'text' => 'Le fatture dei fornitori arrivano in Feesbee da sole.'],
        ['title' => 'PDF ministeriale', 'text' => 'Scarichi la versione leggibile con un clic.'],
        ['title' => 'Stato dei pagamenti', 'text' => 'Segni cosa hai pagato e vedi cosa resta da saldare.'],
    ],
    'image' => 0,
], $args);
?>
<section class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-24 lg:grid-cols-2">
    <div>
        <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
        <div class="mt-8 divide-y divide-line border-y border-line">
            <?php foreach (array_values((array) $p['items']) as $i => $item) : ?>
                <details class="group py-5"<?= $i === 0 ? ' open' : '' ?>><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?><span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 text-stone-text"><?= esc_html((string) ($item['text'] ?? '')) ?></p></details>
            <?php endforeach; ?>
        </div>
    </div>
    <?= View::image($p['image'], '[Screenshot]', 'aspect-[4/3] rounded-[22px] border border-line') ?>
</section>
