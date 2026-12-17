<?php

/**
 * Sezione pricing-estimator — "Quale piano fa per me?": slider sulle fatture all'anno.
 * I piani (nome, soglia fatture, prezzo) arrivano da Feesbee → Piani e prezzi; il JS è in ui.js (data-plan-estimator).
 *
 * @var array<string, mixed> $args  title, label, start, over_text, over_link
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Quale piano fa per te?',
    'label' => "Quante fatture emetti all'anno?",
    'start' => 100,
    'over_text' => 'Oltre %s fatture?',
    'over_link' => null,
], $args);
$table = [];
foreach (Settings::plans() as $plan) {
    $max = (int) preg_replace('/\D+/', '', (string) ($plan['invoices'] ?? ''));
    if ($max > 0) {
        $table[] = ['name' => (string) ($plan['name'] ?? ''), 'max' => $max, 'price' => Settings::price($plan['price_month'] ?? 0)];
    }
}
usort($table, static fn (array $a, array $b): int => $a['max'] <=> $b['max']);
$top = $table === [] ? 800 : (int) end($table)['max'];
$start = max(0, (int) $p['start']);
$first = $table[0] ?? ['name' => '', 'max' => 0, 'price' => ''];
$id = wp_unique_id('pe-');
$over = View::link($p['over_link'], 'Scrivici') ?? ['url' => home_url('/contatti/'), 'title' => 'Scrivici', 'target' => ''];
?>
<section class="mx-auto max-w-4xl px-6 py-20">
    <div class="rounded-[24px] border border-line bg-white p-6 md:p-10" data-plan-estimator>
        <h2 class="text-3xl font-bold"><?= View::headline((string) $p['title']) ?></h2>
        <label for="<?= esc_attr($id) ?>" class="mt-6 block font-semibold"><?= esc_html((string) $p['label']) ?> <output for="<?= esc_attr($id) ?>" class="ml-2 text-honey-700" data-plan-count><?= esc_html((string) $start) ?></output></label>
        <input id="<?= esc_attr($id) ?>" type="range" min="0" max="<?= esc_attr((string) (int) (ceil($top * 1.25 / 100) * 100)) ?>" step="10" value="<?= esc_attr((string) $start) ?>" class="mt-4 w-full accent-[#1F1D1A]" data-plan-range>
        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-sand p-6">
            <div><p class="text-sm text-muted"><?php esc_html_e('Ti consigliamo', 'feesbee'); ?></p><p class="text-3xl font-extrabold" data-plan-name><?= esc_html($first['name']) ?></p><p class="text-stone-text" data-plan-note><?= esc_html(sprintf(__('Fino a %d fatture', 'feesbee'), $first['max'])) ?></p></div>
            <p class="text-right"><span class="text-4xl font-extrabold tracking-tightest" data-plan-price><?= esc_html($first['price']) ?></span><span class="block text-sm text-muted"><?php esc_html_e('al mese + IVA', 'feesbee'); ?></span></p>
        </div>
        <script type="application/json" data-plan-table><?= wp_json_encode($table) ?></script>
        <p class="mt-4 text-sm text-muted" data-plan-over hidden><?= esc_html(sprintf((string) $p['over_text'], (string) $top)) ?> <a href="<?= esc_url($over['url']) ?>"<?= View::linkAttrs($over) ?> class="font-semibold text-ink underline"><?= esc_html($over['title']) ?></a> <?php esc_html_e('per un piano su misura.', 'feesbee'); ?></p>
    </div>
</section>
