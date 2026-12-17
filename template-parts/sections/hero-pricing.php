<?php

/**
 * Sezione hero-pricing — hero centrato e compatto per la pagina prezzi, con garanzie in riga.
 *
 * @var array<string, mixed> $args  eyebrow, title, text, points (una per riga)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'eyebrow' => 'Prezzi',
    'title' => 'Un prezzo *onesto* per ogni attività',
    'text' => 'Tutti i piani includono invio allo SDI e fatture passive. Provi 30 giorni gratis, poi scegli.',
    'points' => "Nessun vincolo\nNessuna carta per la prova\nDocumenti tuoi anche se non rinnovi",
], $args);
?>
<section class="mx-auto max-w-4xl px-6 pt-14 pb-10 text-center md:pt-20">
    <?php if ($p['eyebrow'] !== '') : ?><p class="eyebrow"><?= esc_html((string) $p['eyebrow']) ?></p><?php endif; ?>
    <h1 class="mt-4 text-4xl leading-[1.04] font-extrabold md:text-6xl"><?= View::headline((string) $p['title']) ?></h1>
    <p class="mx-auto mt-5 max-w-2xl text-lg text-stone-text md:text-xl"><?= esc_html((string) $p['text']) ?></p>
    <ul class="mt-6 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm font-semibold text-stone-text">
        <?php foreach (View::lines($p['points']) as $point) : ?><li>✓ <?= esc_html($point) ?></li><?php endforeach; ?>
    </ul>
</section>
