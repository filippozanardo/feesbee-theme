<?php

/**
 * Sezione before-after — prima e dopo Feesbee, a due colonne.
 *
 * @var array<string, mixed> $args  title, before_label, before (una per riga), after_label, after (una per riga)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'La tua settimana, prima e dopo',
    'before_label' => 'Prima',
    'before' => "Fatture rifatte copiando la precedente\nXML dei fornitori sparsi tra mail e cartelle\nA giugno scopri quante tasse devi pagare\nIl commercialista ti chiede i documenti",
    'after_label' => 'Con Feesbee',
    'after' => "Cliente e catalogo pronti, fattura in un minuto\nFatture passive tutte in un posto\nLa stima delle tasse sempre aggiornata\nDocumenti scaricabili quando servono",
], $args);
?>
<section class="bg-sand px-6 py-24">
    <div class="mx-auto max-w-6xl">
        <h2 class="text-center text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
        <div class="mt-12 grid gap-4 md:grid-cols-2">
            <div class="rounded-2xl border border-line bg-white p-8"><p class="text-sm font-bold tracking-wide text-muted uppercase"><?= esc_html((string) $p['before_label']) ?></p><ul class="mt-5 space-y-3 text-stone-text"><?php foreach (View::lines($p['before']) as $line) : ?><li>— <?= esc_html($line) ?></li><?php endforeach; ?></ul></div>
            <div data-brut class="rounded-2xl bg-ink p-8 text-paper"><p class="text-sm font-bold tracking-wide text-honey-400 uppercase"><?= esc_html((string) $p['after_label']) ?></p><ul class="mt-5 space-y-3"><?php foreach (View::lines($p['after']) as $line) : ?><li>✓ <?= esc_html($line) ?></li><?php endforeach; ?></ul></div>
        </div>
    </div>
</section>
