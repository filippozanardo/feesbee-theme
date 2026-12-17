<?php

/**
 * Sezione features-tabs-vertical — schede verticali a sinistra con immagine a destra (frecce su/giù).
 *
 * @var array<string, mixed> $args  title, tabs (list<array{title, text, image}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Un pannello per tutto',
    'tabs' => [
        ['title' => 'Fatture', 'text' => 'Attive, passive, documenti', 'image' => 0],
        ['title' => 'Anagrafiche', 'text' => 'Clienti, fornitori, catalogo', 'image' => 0],
        ['title' => 'Controllo', 'text' => 'Dashboard, report, imposte', 'image' => 0],
    ],
], $args);
$uid = wp_unique_id('tv-');
$tabs = array_values((array) $p['tabs']);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-12 grid gap-8 lg:grid-cols-[300px_1fr]">
        <div class="flex flex-col gap-2" role="tablist" aria-label="<?= esc_attr(str_replace('*', '', (string) $p['title'])) ?>" aria-orientation="vertical">
            <?php foreach ($tabs as $i => $tab) : ?>
                <button type="button" role="tab" id="<?= esc_attr("{$uid}-tab-{$i}") ?>" aria-controls="<?= esc_attr("{$uid}-panel-{$i}") ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i > 0 ? ' tabindex="-1"' : '' ?> class="rounded-xl border border-line bg-white p-4 text-left aria-selected:border-ink aria-selected:bg-honey-50" data-tab><span class="block font-bold"><?= esc_html((string) ($tab['title'] ?? '')) ?></span><span class="text-sm text-muted"><?= esc_html((string) ($tab['text'] ?? '')) ?></span></button>
            <?php endforeach; ?>
        </div>
        <div>
            <?php foreach ($tabs as $i => $tab) : ?>
                <div id="<?= esc_attr("{$uid}-panel-{$i}") ?>" role="tabpanel" aria-labelledby="<?= esc_attr("{$uid}-tab-{$i}") ?>"<?= $i > 0 ? ' hidden' : '' ?>><?= View::image($tab['image'] ?? 0, '[Screenshot ' . mb_strtolower((string) ($tab['title'] ?? '')) . ']', 'aspect-[16/10] rounded-[22px] border border-line') ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
