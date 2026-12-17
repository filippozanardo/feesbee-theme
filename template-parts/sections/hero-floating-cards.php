<?php

/**
 * Sezione hero-floating-cards — hero diviso con screenshot e piccole schede "fluttuanti".
 *
 * @var array<string, mixed> $args  title, text, primary, secondary, image, card1_title, card1_text, card2_label, card2_value
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'La fattura parte. Tu torni *al tuo lavoro*.',
    'text' => 'Feesbee invia allo SDI, segue le notifiche e ti avvisa solo quando serve.',
    'primary' => null,
    'secondary' => null,
    'image' => 0,
    'card1_title' => 'Fattura 46/2026 consegnata',
    'card1_text' => 'Ricevuta SDI disponibile · esempio',
    'card2_label' => 'Da mettere da parte per le tasse',
    'card2_value' => '[1.950 €]',
], $args);
?>
<section class="mx-auto grid max-w-7xl items-center gap-14 px-6 py-16 md:py-24 lg:grid-cols-2">
    <div>
        <h1 class="text-5xl leading-[1.02] font-extrabold md:text-6xl"><?= View::headline((string) $p['title']) ?></h1>
        <p class="mt-6 max-w-xl text-lg leading-relaxed text-stone-text"><?= esc_html((string) $p['text']) ?></p>
        <div class="mt-8 flex flex-wrap gap-3">
            <?= View::button($p['primary'], 'btn-primary h-14 px-7 text-[17px]', 'Prova gratis 30 giorni', Settings::registerUrl()) ?>
            <?= View::button($p['secondary'], 'btn-outline h-14 px-7 text-[17px]', 'Come funziona', home_url('/funzionalita/')) ?>
        </div>
    </div>
    <div class="relative pb-10 pl-6">
        <?= View::image($p['image'], '[Screenshot, 1200×900]', 'aspect-[4/3] rounded-[22px] border border-line') ?>
        <?php if ($p['card1_title'] !== '') : ?>
            <div class="absolute -bottom-2 left-0 w-64 animate-float rounded-2xl border border-line bg-white p-4 shadow-[0_20px_50px_rgba(31,29,26,0.12)]">
                <p class="flex items-center gap-2 text-sm font-semibold"><span class="size-2.5 animate-pulse-soft rounded-full bg-ok-fg" aria-hidden="true"></span><?= esc_html((string) $p['card1_title']) ?></p>
                <p class="mt-1 text-xs text-muted"><?= esc_html((string) $p['card1_text']) ?></p>
            </div>
        <?php endif; ?>
        <?php if ($p['card2_value'] !== '') : ?>
            <div class="absolute top-6 -right-2 animate-float rounded-2xl [animation-delay:-3s] bg-ink p-4 text-paper shadow-[0_20px_50px_rgba(31,29,26,0.2)]">
                <p class="text-xs text-muted-dark"><?= esc_html((string) $p['card2_label']) ?></p>
                <p class="mt-1 text-2xl font-extrabold text-honey-400"><?= esc_html((string) $p['card2_value']) ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>
