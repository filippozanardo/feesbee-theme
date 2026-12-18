<?php

/**
 * Sezione features-checklist-dark — due colonne di punti con spunta su fondo scuro.
 *
 * @var array<string, mixed> $args  left_title, left (una per riga), right_title, right (una per riga)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'left_title' => 'Cosa puoi fare',
    'left' => "Creare fatture elettroniche in pochi secondi\nScegliere clienti e prodotti dal tuo archivio\nCalcolare in automatico imponibile e IVA\nSalvare la fattura come bozza",
    'right_title' => 'Cosa ci guadagni',
    'right' => "Meno passaggi per emettere una fattura\nDati ordinati e facili da trovare\nTutti i documenti in un unico spazio\nLo storico completo delle fatture emesse",
], $args);
?>
<section class="bg-ink px-6 py-24 text-paper">
    <div class="mx-auto grid max-w-7xl gap-6 md:grid-cols-2">
        <?php foreach ([[$p['left_title'], $p['left']], [$p['right_title'], $p['right']]] as [$title, $items]) : ?>
            <div class="rounded-2xl border border-ink-700 bg-ink-800 p-8">
                <h2 class="text-2xl font-bold"><?= esc_html((string) $title) ?></h2>
                <ul class="mt-6 space-y-3 text-[17px]">
                    <?php foreach (View::lines($items) as $item) : ?>
                        <li class="flex gap-3"><?= View::check('mt-1 size-5 shrink-0 text-honey-400') ?><?= esc_html($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</section>
