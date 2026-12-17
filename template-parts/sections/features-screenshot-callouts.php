<?php

/**
 * Sezione features-screenshot-callouts — screenshot grande con 3 punti numerati spiegati sotto.
 *
 * @var array<string, mixed> $args  title, image, points (list<array{title, text, x, y}>: posizione del numero in %)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'La dashboard che ti dice *come sta andando*.',
    'image' => 0,
    'points' => [
        ['title' => 'Totale fatturato', 'text' => 'Nel periodo che scegli, aggiornato a ogni fattura.', 'x' => 12, 'y' => 18],
        ['title' => 'Andamento mensile', 'text' => 'Vedi subito i mesi buoni e quelli da recuperare.', 'x' => 55, 'y' => 45],
        ['title' => 'Codice destinatario', 'text' => 'Sempre in vista, da dare ai fornitori: [KRRH6B9]', 'x' => 85, 'y' => 75],
    ],
], $args);
$points = array_values((array) $p['points']);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <h2 class="max-w-3xl text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <div data-brut class="relative mt-12 overflow-hidden rounded-[22px] border border-line bg-white">
        <?= View::image($p['image'], '[Screenshot dashboard, 2400×1200]', 'aspect-[16/8]', 'full') ?>
        <?php foreach ($points as $i => $point) : ?>
            <span class="absolute flex size-9 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-ink font-bold text-honey-400 ring-4 ring-white" style="left:<?= (float) ($point['x'] ?? 50) ?>%;top:<?= (float) ($point['y'] ?? 50) ?>%" aria-hidden="true"><?= $i + 1 ?></span>
        <?php endforeach; ?>
    </div>
    <ol class="mt-8 grid gap-6 md:grid-cols-3">
        <?php foreach ($points as $i => $point) : ?>
            <li class="flex gap-4"><span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-ink font-bold text-honey-400"><?= $i + 1 ?></span><div><h3 class="font-bold"><?= esc_html((string) ($point['title'] ?? '')) ?></h3><p class="mt-1 text-stone-text"><?= esc_html((string) ($point['text'] ?? '')) ?></p></div></li>
        <?php endforeach; ?>
    </ol>
</section>
