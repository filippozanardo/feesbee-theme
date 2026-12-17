<?php

/**
 * Sezione hero-dark — hero scuro con screenshot grande che "esce" dalla sezione.
 *
 * @var array<string, mixed> $args  badge, title, text, primary, secondary, image
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'badge' => 'Fatturazione elettronica per partite IVA',
    'title' => 'Meno burocrazia. *Più tempo* per il tuo lavoro.',
    'text' => 'Fatture allo SDI, fornitori, documenti e previsione delle tasse in un unico pannello. Da 4,99 € al mese.',
    'primary' => null,
    'secondary' => null,
    'image' => 0,
], $args);
?>
<section class="bg-ink px-6 pt-20 text-paper md:pt-28">
    <div class="mx-auto max-w-5xl text-center">
        <?php if ($p['badge'] !== '') : ?>
            <p class="inline-flex items-center gap-2 rounded-full border border-ink-700 px-3.5 py-1.5 text-sm font-semibold text-muted-dark"><span class="size-2 animate-pulse-soft rounded-full bg-honey-500" aria-hidden="true"></span><?= esc_html((string) $p['badge']) ?></p>
        <?php endif; ?>
        <h1 class="mt-6 text-5xl leading-[1.02] font-extrabold md:text-7xl"><?= View::headline((string) $p['title'], dark: true) ?></h1>
        <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-muted-dark md:text-xl"><?= esc_html((string) $p['text']) ?></p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <?= View::button($p['primary'], 'btn-primary h-14 px-7 text-[17px]', 'Prova gratis 30 giorni', Settings::registerUrl()) ?>
            <?= View::button($p['secondary'], 'btn h-14 border-[1.5px] border-ink-700 px-7 text-[17px] text-paper hover:border-paper', 'Scopri le funzionalità', home_url('/funzionalita/')) ?>
        </div>
    </div>
    <div class="mx-auto mt-16 max-w-6xl translate-y-16 overflow-hidden rounded-t-[22px] border border-b-0 border-ink-700 bg-ink-800 shadow-[0_-20px_80px_rgba(245,184,0,0.08)]">
        <?= View::image($p['image'], '[Screenshot dashboard, 2400×1200]', 'aspect-[16/8] bg-ink-800! text-muted-dark', 'full', ['sizes' => '(min-width: 1152px) 1152px, 100vw']) ?>
    </div>
</section>
<div class="h-16 bg-paper" aria-hidden="true"></div>
