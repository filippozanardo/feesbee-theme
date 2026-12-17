<?php

/**
 * Sezione hero-stats — hero con titolo e tre numeri chiave sotto. Usa solo numeri reali.
 *
 * @var array<string, mixed> $args  title, primary, secondary, stats (list<array{label, value, suffix}>)
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'La fatturazione elettronica che non ti fa *perdere tempo*.',
    'primary' => null,
    'secondary' => null,
    'stats' => [
        ['label' => 'Fatture inviate ogni mese', 'value' => '[0.000]', 'suffix' => ''],
        ['label' => 'Prova gratuita', 'value' => '30 giorni', 'suffix' => ''],
        ['label' => 'Per iniziare', 'value' => '4,99 €', 'suffix' => ' / mese'],
    ],
], $args);
?>
<section class="mx-auto max-w-7xl px-6 pt-16 pb-20 md:pt-24">
    <h1 class="max-w-4xl text-5xl leading-[1.02] font-extrabold md:text-7xl"><?= View::headline((string) $p['title']) ?></h1>
    <div class="mt-8 flex flex-wrap gap-3">
        <?= View::button($p['primary'], 'btn-primary h-14 px-7 text-[17px]', 'Prova gratis', Settings::registerUrl()) ?>
        <?= View::button($p['secondary'], 'btn-outline h-14 px-7 text-[17px]', 'Da 4,99 € al mese', home_url('/prezzi/')) ?>
    </div>
    <dl class="mt-16 grid gap-6 border-t border-line pt-8 sm:grid-cols-3">
        <?php foreach ((array) $p['stats'] as $stat) : ?>
            <div><dt class="text-sm font-semibold text-muted"><?= esc_html((string) ($stat['label'] ?? '')) ?></dt><dd class="mt-1 text-4xl font-extrabold tracking-tightest"><?= esc_html((string) ($stat['value'] ?? '')) ?><?php if (($stat['suffix'] ?? '') !== '') : ?><span class="text-lg font-semibold text-muted"><?= esc_html((string) $stat['suffix']) ?></span><?php endif; ?></dd></div>
        <?php endforeach; ?>
    </dl>
</section>
