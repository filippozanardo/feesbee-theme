<?php

/**
 * Sezione pricing-receipt — prezzi come uno scontrino (listino in mono, bordi strappati).
 * I piani arrivano da Feesbee → Piani e prezzi.
 *
 * @var array<string, mixed> $args  title, text, cta, header, subheader, extras (list<array{label, value}>), footer
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Il conto, *tutto qui*.',
    'text' => 'Tre piani: cambia solo quante fatture fai. 30 giorni gratis, nessun vincolo, e se non rinnovi i tuoi documenti restano tuoi.',
    'cta' => null,
    'header' => 'FEESBEE · LISTINO',
    'subheader' => 'al mese, IVA esclusa',
    'extras' => [
        ['label' => 'Prova gratuita', 'value' => '30 gg'],
        ['label' => 'Firma digitale', 'value' => 'non serve'],
        ['label' => 'Migrazione dati', 'value' => 'la facciamo noi'],
    ],
    'footer' => 'grazie e buon lavoro',
], $args);
$plans = Settings::get('plans', []);
if (!is_array($plans) || $plans === []) {
    $plans = [
        ['name' => 'Basic', 'invoices' => '130 fatture', 'price_month' => 4.99],
        ['name' => 'Premium', 'invoices' => '260 fatture', 'price_month' => 12.99],
        ['name' => 'Advanced', 'invoices' => '800 fatture', 'price_month' => 21.99],
    ];
}
?>
<section class="mx-auto grid max-w-7xl items-center gap-14 px-6 py-24 lg:grid-cols-[1fr_440px]">
    <div>
        <h2 class="text-4xl leading-[1.05] font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
        <p class="mt-5 max-w-lg text-lg leading-relaxed text-stone-text"><?= esc_html((string) $p['text']) ?></p>
        <?= View::button($p['cta'], 'btn-primary mt-8 h-14 px-7 text-[17px]', 'Prova gratis 30 giorni', Settings::registerUrl()) ?>
    </div>
    <div class="receipt rotate-1 text-[15px] text-ink">
        <p class="text-center font-semibold tracking-[0.12em]"><?= esc_html((string) $p['header']) ?></p>
        <p class="mt-1 mb-5 text-center text-xs text-muted"><?= esc_html((string) $p['subheader']) ?></p>
        <dl class="grid grid-cols-[1fr_auto] gap-y-4 border-t border-dashed border-line-strong pt-4">
            <?php foreach ($plans as $plan) : ?>
                <dt><?= esc_html(mb_strtoupper((string) ($plan['name'] ?? ''))) ?><span class="block text-xs text-muted"><?= esc_html((string) ($plan['invoices'] ?? '')) ?></span></dt>
                <dd class="font-semibold"><?= esc_html(number_format_i18n((float) ($plan['price_month'] ?? 0), 2)) ?></dd>
            <?php endforeach; ?>
        </dl>
        <dl class="mt-4 grid grid-cols-[1fr_auto] gap-y-1.5 border-t border-dashed border-line-strong pt-3 text-[13px] text-stone-text">
            <?php foreach ((array) $p['extras'] as $row) : ?>
                <dt><?= esc_html((string) ($row['label'] ?? '')) ?></dt><dd><?= esc_html((string) ($row['value'] ?? '')) ?></dd>
            <?php endforeach; ?>
        </dl>
        <p class="mt-5 text-center text-xs text-muted"><?= esc_html((string) $p['footer']) ?></p>
    </div>
</section>
