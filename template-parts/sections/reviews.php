<?php

/**
 * Sezione reviews — tre recensioni. Usa SOLO recensioni reali (Trustpilot o con consenso del cliente).
 *
 * @var array<string, mixed> $args  title, link, items (list<array{text, name, role, stars}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$sample = ['text' => '[Testo della recensione reale]', 'name' => '[Nome]', 'role' => '[Professione, città]', 'stars' => 5];
$p = View::props([
    'title' => 'Cosa dice chi usa Feesbee',
    'link' => null,
    'items' => [$sample, $sample, $sample],
], $args);
?>
<section class="bg-sand px-6 py-24">
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
            <?= View::button($p['link'], 'font-semibold underline underline-offset-4', 'Tutte le recensioni su Trustpilot →', '#') ?>
        </div>
        <div class="mt-10 grid gap-4 md:grid-cols-3">
            <?php foreach ((array) $p['items'] as $item) :
                View::component('review', ['item' => $item, 'class' => 'card flex flex-col p-7', 'quote' => 'mt-4 flex-1 text-lg leading-relaxed', 'tag' => 'figure']);
            endforeach; ?>
        </div>
    </div>
</section>
