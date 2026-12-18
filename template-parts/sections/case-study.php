<?php

/**
 * Sezione case-study — storia di un cliente: prima, con Feesbee, risultato. Solo con il suo consenso.
 *
 * @var array<string, mixed> $args  image, eyebrow, title, before, with, result, link
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'image' => 0,
    'eyebrow' => 'Storie di clienti',
    'title' => '[Nome], [professione]: “[il risultato in una frase]”',
    'before' => '[Situazione]',
    'with' => '[Cosa usa]',
    'result' => '[−4 ore/mese]',
    'link' => null,
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <div class="grid overflow-hidden rounded-[28px] border border-line bg-white lg:grid-cols-[1fr_1.2fr]">
        <?= View::image($p['image'], '[Foto del cliente]', 'min-h-72', 'large') ?>
        <div class="p-8 md:p-12">
            <p class="eyebrow"><?= esc_html((string) $p['eyebrow']) ?></p>
            <h2 class="mt-3 text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
            <dl class="mt-8 grid gap-6 sm:grid-cols-3">
                <div><dt class="text-sm text-muted"><?php esc_html_e('Prima', 'feesbee'); ?></dt><dd class="mt-1 font-semibold"><?= esc_html((string) $p['before']) ?></dd></div>
                <div><dt class="text-sm text-muted"><?php esc_html_e('Con Feesbee', 'feesbee'); ?></dt><dd class="mt-1 font-semibold"><?= esc_html((string) $p['with']) ?></dd></div>
                <div><dt class="text-sm text-muted"><?php esc_html_e('Risultato', 'feesbee'); ?></dt><dd class="mt-1 text-2xl font-extrabold"><?= esc_html((string) $p['result']) ?></dd></div>
            </dl>
            <?= View::button($p['link'], 'mt-8 inline-block font-semibold underline underline-offset-4', 'Leggi la storia completa', '#') ?>
        </div>
    </div>
</section>
