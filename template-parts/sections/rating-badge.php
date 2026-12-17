<?php

/**
 * Sezione rating-badge — punteggio Trustpilot e invito a lasciare una recensione. Dati reali dal profilo.
 *
 * @var array<string, mixed> $args  score, count_text, read_link, write_link
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'score' => '[4,8]',
    'count_text' => '[n] recensioni su Trustpilot',
    'read_link' => null,
    'write_link' => null,
], $args);
?>
<section class="px-6 py-12">
    <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-6 rounded-2xl border border-line bg-white p-6 md:p-8">
        <div class="flex items-center gap-5">
            <p class="text-5xl font-extrabold tracking-tightest"><?= esc_html((string) $p['score']) ?></p>
            <div><p class="text-honey-600" aria-hidden="true">★★★★★</p><p class="text-sm text-stone-text"><?= esc_html((string) $p['count_text']) ?></p></div>
        </div>
        <div class="flex flex-wrap gap-3">
            <?= View::button($p['read_link'], 'btn-outline', 'Leggi le recensioni', '#') ?>
            <?= View::button($p['write_link'], 'btn-dark', 'Lascia la tua', '#') ?>
        </div>
    </div>
</section>
