<?php

/**
 * Sezione trust-strip — fascia di garanzie sotto l'hero o vicino ai prezzi. Verifica ogni voce.
 *
 * @var array<string, mixed> $args  items (una per riga)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'items' => "Invio allo SDI tramite intermediario accreditato\nPagamenti sicuri con Stripe\nNessuna installazione\nAssistenza in italiano\n[Dati su server in UE: verifica]",
], $args);
?>
<section class="border-y border-line bg-white px-6 py-6">
    <ul class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-10 gap-y-3 text-sm font-semibold text-stone-text">
        <?php foreach (View::lines($p['items']) as $item) : ?><li><?= esc_html($item) ?></li><?php endforeach; ?>
    </ul>
</section>
