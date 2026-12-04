<?php

/**
 * Sezione hero-invoice — hero con la fattura "di carta" e il timbro CONSEGNATA.
 * Segno distintivo di Feesbee: va in home.
 *
 * @var array<string, mixed> $args  badge, title (*parola* = evidenziatore), text, cta, show_demo, note
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$props = View::props([
    'badge' => 'Per forfettari, professionisti e PMI',
    'title' => 'Fatture elettroniche giuste al *primo invio*.',
    'text' => 'Feesbee le invia allo SDI e ti avvisa se qualcosa non va. Se una fattura torna indietro, sai perché e cosa correggere.',
    'cta' => null,
    'show_demo' => true,
    'note' => 'Da 4,99 € al mese · nessuna carta per la prova',
], $args ?? []);
$cta = View::link($props['cta']) ?? ['url' => Settings::registerUrl(), 'title' => 'Prova gratis 30 giorni', 'target' => ''];
?>
<section class="mx-auto grid max-w-7xl items-center gap-14 px-6 pt-14 pb-24 md:pt-20 lg:grid-cols-[1.05fr_1fr]">
    <div>
        <?php if ($props['badge'] !== '') : ?>
            <p class="inline-flex rounded-full bg-honey-100 px-3.5 py-1.5 text-sm font-semibold text-honey-800"><?= esc_html((string) $props['badge']) ?></p>
        <?php endif; ?>
        <h1 class="mt-6 text-5xl leading-[1.02] font-extrabold md:text-7xl"><?= View::headline((string) $props['title']) ?></h1>
        <p class="mt-6 max-w-xl text-lg leading-relaxed text-stone-text md:text-xl"><?= esc_html((string) $props['text']) ?></p>
        <div class="mt-8 flex flex-wrap items-center gap-3">
            <a href="<?= esc_url($cta['url']) ?>" class="btn-primary h-14 px-7 text-[17px]"<?= View::linkAttrs($cta) ?>><?= esc_html($cta['title']) ?></a>
            <?php if ($props['show_demo']) : ?>
                <button type="button" class="btn-outline h-14 px-7 text-[17px]" data-video-open><?php esc_html_e('Guarda la demo', 'feesbee'); ?></button>
            <?php endif; ?>
        </div>
        <?php if ($props['note'] !== '') : ?>
            <p class="mt-5 text-sm text-muted"><?= esc_html((string) $props['note']) ?></p>
        <?php endif; ?>
    </div>
    <div class="relative mx-auto w-full max-w-md py-6" aria-hidden="true">
        <div class="absolute inset-0 translate-x-5 translate-y-4 rotate-3 rounded-md border border-line bg-white"></div>
        <div data-brut class="relative -rotate-2 rounded-md border border-line bg-white p-8 font-mono text-[13px] text-stone-text shadow-[0_30px_60px_rgba(31,29,26,0.10)]">
            <div class="flex items-start justify-between">
                <?php View::component('bee-mark'); ?>
                <div class="text-right"><p class="text-[15px] font-semibold text-ink">FATTURA 47/<?= esc_html(wp_date('Y')) ?></p><p class="mt-1"><?= esc_html(wp_date('d/m/Y')) ?></p></div>
            </div>
            <p class="mt-8 leading-7">Cliente: Rossi Srl<br>P.IVA 01234567890<br>Cod. destinatario <span class="code-chip">KRRH6B9</span></p>
            <dl class="mt-6 grid grid-cols-[1fr_auto] gap-y-2.5 border-t border-dashed border-line-strong pt-4">
                <dt>Consulenza novembre</dt><dd>800,00</dd>
                <dt>Bollo virtuale</dt><dd>2,00</dd>
                <dt class="font-semibold text-ink">Totale</dt><dd class="font-semibold text-ink">802,00 €</dd>
            </dl>
            <p class="mt-10 text-right"><span class="stamp font-sans text-xl">Consegnata<span class="block text-[11px] font-semibold tracking-wide normal-case">SDI · <?= esc_html(wp_date('d/m')) ?> · 10:42</span></span></p>
            <p class="mt-4 text-[11px] text-muted">Dati di esempio</p>
        </div>
    </div>
</section>
