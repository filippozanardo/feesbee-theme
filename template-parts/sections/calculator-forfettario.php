<?php

/**
 * Sezione calculator-forfettario — stima tasse per forfettari (JS in ui.js, data-calc).
 * I parametri sono valori iniziali modificabili: VERIFICA aliquote e contributi dell'anno prima di pubblicare.
 *
 * @var array<string, mixed> $args  revenue, coefficient, rate (5|15), inps, ateco_note, inps_note, disclaimer, cta
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'revenue' => 30000,
    'coefficient' => 78,
    'rate' => '15',
    'inps' => 26.07,
    'ateco_note' => 'Dipende dal codice ATECO. [Link alla tabella ufficiale]',
    'inps_note' => "[Verifica: gestione separata INPS dell'anno in corso. Artigiani e commercianti hanno regole diverse.]",
    'disclaimer' => 'Stima indicativa, non sostituisce il commercialista. Feesbee la aggiorna da sola con le tue fatture.',
    'cta' => null,
], $args);
$id = wp_unique_id('c-');
$input = 'mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base';
$radio = 'flex min-h-12 flex-1 cursor-pointer items-center justify-center rounded-xl border border-line has-checked:border-ink has-checked:bg-honey-50';
$rows = ['imponibile' => __('Reddito imponibile', 'feesbee'), 'imposta' => __('Imposta sostitutiva', 'feesbee'), 'contributi' => __('Contributi', 'feesbee')];
?>
<section class="mx-auto max-w-7xl px-6 py-16">
    <div class="grid gap-8 lg:grid-cols-[1fr_1fr]" data-calc>
        <form class="card grid gap-5 p-6 md:p-8" onsubmit="return false">
            <h2 class="text-2xl font-bold"><?php esc_html_e('I tuoi dati', 'feesbee'); ?></h2>
            <div><label for="<?= esc_attr($id) ?>-ricavi" class="block text-sm font-semibold"><?php esc_html_e("Ricavi incassati nell'anno (€)", 'feesbee'); ?></label><input id="<?= esc_attr($id) ?>-ricavi" type="number" inputmode="decimal" min="0" step="100" value="<?= esc_attr((string) (float) $p['revenue']) ?>" class="<?= esc_attr($input) ?>" data-calc-ricavi></div>
            <div><label for="<?= esc_attr($id) ?>-coeff" class="block text-sm font-semibold"><?php esc_html_e('Coefficiente di redditività (%)', 'feesbee'); ?></label><input id="<?= esc_attr($id) ?>-coeff" type="number" min="0" max="100" step="1" value="<?= esc_attr((string) (float) $p['coefficient']) ?>" class="<?= esc_attr($input) ?>" data-calc-coeff><?php if ($p['ateco_note'] !== '') : ?><p class="mt-1 text-sm text-muted"><?= esc_html((string) $p['ateco_note']) ?></p><?php endif; ?></div>
            <fieldset><legend class="text-sm font-semibold"><?php esc_html_e('Imposta sostitutiva', 'feesbee'); ?></legend>
                <div class="mt-2 flex gap-2">
                    <label class="<?= esc_attr($radio) ?>"><input type="radio" name="<?= esc_attr($id) ?>-aliq" value="5" class="sr-only" data-calc-aliq<?= (string) $p['rate'] === '5' ? ' checked' : '' ?>> <?php esc_html_e('5% (start-up)', 'feesbee'); ?></label>
                    <label class="<?= esc_attr($radio) ?>"><input type="radio" name="<?= esc_attr($id) ?>-aliq" value="15" class="sr-only" data-calc-aliq<?= (string) $p['rate'] !== '5' ? ' checked' : '' ?>> 15%</label>
                </div>
            </fieldset>
            <div><label for="<?= esc_attr($id) ?>-inps" class="block text-sm font-semibold"><?php esc_html_e('Aliquota contributi (%)', 'feesbee'); ?></label><input id="<?= esc_attr($id) ?>-inps" type="number" min="0" max="50" step="0.01" value="<?= esc_attr((string) (float) $p['inps']) ?>" class="<?= esc_attr($input) ?>" data-calc-inps><?php if ($p['inps_note'] !== '') : ?><p class="mt-1 text-sm text-muted"><?= esc_html((string) $p['inps_note']) ?></p><?php endif; ?></div>
            <div><label for="<?= esc_attr($id) ?>-versati" class="block text-sm font-semibold"><?php esc_html_e("Contributi versati nell'anno, deducibili (€)", 'feesbee'); ?></label><input id="<?= esc_attr($id) ?>-versati" type="number" min="0" step="100" value="0" class="<?= esc_attr($input) ?>" data-calc-versati></div>
        </form>
        <div class="rounded-[24px] bg-ink p-6 text-paper md:p-8" aria-live="polite">
            <h2 class="text-2xl font-bold"><?php esc_html_e('Stima', 'feesbee'); ?></h2>
            <dl class="mt-6 divide-y divide-ink-700">
                <?php foreach ($rows as $key => $label) : ?><div class="flex justify-between gap-4 py-3"><dt class="text-muted-dark"><?= esc_html($label) ?></dt><dd class="font-semibold whitespace-nowrap" data-calc-out="<?= esc_attr($key) ?>">—</dd></div><?php endforeach; ?>
            </dl>
            <div class="mt-6 rounded-2xl bg-ink-800 p-5"><p class="text-muted-dark"><?php esc_html_e('Ti resta, circa', 'feesbee'); ?></p><p class="mt-1 text-5xl font-extrabold tracking-tightest text-honey-400" data-calc-out="netto">—</p><p class="mt-1 text-sm text-muted-dark" data-calc-out="mese">—</p></div>
            <?php if ($p['disclaimer'] !== '') : ?><p class="mt-6 text-sm text-muted-dark"><?= esc_html((string) $p['disclaimer']) ?></p><?php endif; ?>
            <?= View::button($p['cta'], 'btn-primary mt-6', 'Calcolala sulle tue fatture', Settings::registerUrl()) ?>
        </div>
    </div>
</section>
