<?php

/**
 * Sezione problem-solution — problemi comuni, ognuno con la sua soluzione.
 *
 * @var array<string, mixed> $args  title, rows (list<array{problem, solution}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'I problemi che conosci. Le soluzioni che *ti mancavano*.',
    'rows' => [
        ['problem' => '“La fattura è stata scartata e non capisco perché.”', 'solution' => 'Feesbee ti mostra il motivo e cosa correggere.'],
        ['problem' => '“Non so mai quanto mettere da parte per le tasse.”', 'solution' => 'La previsione imposte si aggiorna a ogni fattura.'],
        ['problem' => '“Perdo tempo a copiare i dati dei clienti.”', 'solution' => 'Scrivi la partita IVA, il resto arriva dalla Camera di Commercio.'],
    ],
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <h2 class="max-w-3xl text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-12 space-y-4">
        <?php foreach ((array) $p['rows'] as $row) : ?>
            <div class="grid gap-4 rounded-2xl border border-line bg-white p-6 md:grid-cols-[1fr_auto_1fr] md:items-center"><p class="text-lg text-stone-text"><?= esc_html((string) ($row['problem'] ?? '')) ?></p><span class="hidden text-2xl text-honey-700 md:block" aria-hidden="true">→</span><p class="text-lg font-semibold"><?= esc_html((string) ($row['solution'] ?? '')) ?></p></div>
        <?php endforeach; ?>
    </div>
</section>
