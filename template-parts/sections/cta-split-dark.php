<?php

/**
 * Sezione cta-split-dark — CTA scura divisa: testo a sinistra, punti chiave e pulsanti a destra.
 *
 * @var array<string, mixed> $args  title, text, points (una per riga), primary, secondary
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Passa a Feesbee *in un pomeriggio*.',
    'text' => 'Ti portiamo noi clienti, fatture e catalogo dal vecchio software.',
    'points' => "Migrazione fatta a mano dal nostro team\nStorico delle fatture consultabile\nDa 4,99 € al mese dopo la prova",
    'primary' => null,
    'secondary' => null,
], $args);
?>
<section class="px-6 py-24">
    <div class="mx-auto grid max-w-7xl items-center gap-10 rounded-[28px] bg-ink p-8 text-paper md:p-14 lg:grid-cols-2">
        <div>
            <h2 class="text-3xl leading-[1.05] font-extrabold md:text-5xl"><?= View::headline((string) $p['title'], dark: true) ?></h2>
            <p class="mt-4 text-lg text-muted-dark"><?= esc_html((string) $p['text']) ?></p>
        </div>
        <div class="rounded-2xl bg-ink-800 p-6">
            <ul class="space-y-3">
                <?php foreach (View::lines($p['points']) as $point) : ?><li class="flex gap-3"><?= View::check('mt-1 size-5 shrink-0 text-honey-400') ?><?= esc_html($point) ?></li><?php endforeach; ?>
            </ul>
            <div class="mt-6 flex flex-wrap gap-3">
                <?= View::button($p['primary'], 'btn-primary', 'Prova gratis', Settings::registerUrl()) ?>
                <?= View::button($p['secondary'], 'btn border-[1.5px] border-ink-700 text-paper hover:border-paper', 'Richiedi la migrazione', home_url('/migrazione-dati/')) ?>
            </div>
        </div>
    </div>
</section>
