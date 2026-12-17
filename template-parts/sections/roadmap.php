<?php

/**
 * Sezione roadmap — cosa è uscito, cosa stiamo facendo, cosa arriva.
 *
 * @var array<string, mixed> $args  title, released, progress, planned (una voce per riga), note, note_link
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'A cosa stiamo lavorando',
    'released' => "[Funzione]\n[Funzione]",
    'progress' => "[Es. strumenti per commercialisti]\n[Funzione]",
    'planned' => "[Funzione]\n[Funzione]",
    'note' => "Hai un'idea?",
    'note_link' => null,
], $args);
$columns = [
    ['label' => 'Rilasciato', 'dot' => 'bg-ok-fg', 'items' => $p['released']],
    ['label' => 'In sviluppo', 'dot' => 'bg-honey-500', 'items' => $p['progress']],
    ['label' => 'In programma', 'dot' => 'bg-line', 'items' => $p['planned']],
];
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-12 grid gap-4 md:grid-cols-3">
        <?php foreach ($columns as $column) : ?>
            <div class="rounded-2xl bg-sand p-6"><p class="flex items-center gap-2 font-bold"><span class="size-2.5 rounded-full <?= esc_attr($column['dot']) ?>" aria-hidden="true"></span><?= esc_html($column['label']) ?></p><ul class="mt-4 space-y-2"><?php foreach (View::lines($column['items']) as $item) : ?><li class="card p-4"><?= esc_html($item) ?></li><?php endforeach; ?></ul></div>
        <?php endforeach; ?>
    </div>
    <?php if ($p['note'] !== '') : ?>
        <p class="mt-6 text-stone-text"><?= esc_html((string) $p['note']) ?> <?= View::button($p['note_link'], 'font-semibold text-ink underline', 'Raccontacela', home_url('/contatti/')) ?>.</p>
    <?php endif; ?>
</section>
