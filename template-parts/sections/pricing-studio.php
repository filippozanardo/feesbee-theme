<?php

/**
 * Sezione pricing-studio — riquadro scuro per studi e volumi alti, con contatto diretto.
 *
 * @var array<string, mixed> $args  title, text, primary, secondary
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Gestisci molti clienti o molte fatture?',
    'text' => 'Per studi professionali e volumi alti prepariamo un piano su misura. [Condizioni da definire]',
    'primary' => null,
    'secondary' => null,
], $args);
?>
<section class="px-6 py-16">
    <div class="mx-auto grid max-w-7xl items-center gap-8 rounded-[24px] bg-ink p-8 text-paper md:p-12 lg:grid-cols-[1.4fr_1fr]">
        <div><h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title'], true) ?></h2><p class="mt-3 text-lg text-muted-dark"><?= esc_html((string) $p['text']) ?></p></div>
        <div class="flex flex-wrap gap-3 lg:justify-end">
            <?= View::button($p['primary'], 'btn-primary', 'Parliamone', home_url('/contatti/')) ?>
            <?= View::button($p['secondary'], 'btn border-[1.5px] border-ink-700 text-paper hover:border-paper', 'Area Studio per commercialisti', home_url('/per-chi-e/commercialisti/')) ?>
        </div>
    </div>
</section>
