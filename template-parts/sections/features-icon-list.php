<?php

/**
 * Sezione features-icon-list — lista compatta di funzioni in due colonne.
 *
 * @var array<string, mixed> $args  title, items (list<array{title, text}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Incluso in ogni piano',
    'items' => [
        ['title' => 'Invio allo SDI', 'text' => 'Con notifiche e ricevute di consegna.'],
        ['title' => 'Fatture passive', 'text' => 'Ricevute in automatico.'],
        ['title' => 'Preventivi, proforma, DDT, ordini', 'text' => 'Tutti i documenti commerciali.'],
        ['title' => 'Clienti dalla Camera di Commercio', 'text' => 'Anagrafiche compilate da sole.'],
        ['title' => 'Report e dashboard', 'text' => 'Fatturato, incassi, clienti, fornitori.'],
        ['title' => 'Simulazione imposte', 'text' => 'Forfettario, ordinario, società.'],
        ['title' => 'Documenti personalizzati', 'text' => 'Logo, colori e template.'],
        ['title' => 'Assistenza in italiano', 'text' => 'Ti risponde chi sviluppa Feesbee.'],
    ],
], $args);
?>
<section class="mx-auto max-w-5xl px-6 py-20">
    <h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
    <ul class="mt-8 grid gap-x-10 gap-y-5 sm:grid-cols-2">
        <?php foreach ((array) $p['items'] as $item) : ?>
            <li class="flex gap-4"><?= View::check('mt-0.5 size-6 shrink-0 text-honey-700') ?><div><p class="font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></p><?php if (($item['text'] ?? '') !== '') : ?><p class="text-stone-text"><?= esc_html((string) $item['text']) ?></p><?php endif; ?></div></li>
        <?php endforeach; ?>
    </ul>
</section>
