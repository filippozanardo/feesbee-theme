<?php

/**
 * Sezione pricing-rows — piani in righe compatte. I piani arrivano da Feesbee → Piani e prezzi.
 *
 * @var array<string, mixed> $args  title, button, note
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'I piani',
    'button' => 'Prova',
    'note' => 'Prezzi IVA esclusa. 30 giorni gratis.',
], $args);
?>
<section class="mx-auto max-w-5xl px-6 py-20">
    <h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
    <ul class="mt-8 divide-y divide-line rounded-2xl border border-line bg-white">
        <?php foreach (Settings::plans() as $plan) :
            $featured = !empty($plan['highlighted']);
            $meta = implode(' · ', array_filter([(string) ($plan['invoices'] ?? ''), mb_strtolower((string) ($plan['description'] ?? ''))]));
            ?>
            <li class="<?= esc_attr(($featured ? 'bg-honey-50 ' : '') . 'grid gap-3 p-6 sm:grid-cols-[1fr_auto_auto] sm:items-center') ?>">
                <div><p class="text-lg font-bold"><?= esc_html((string) ($plan['name'] ?? '')) ?></p><?php if ($meta !== '') : ?><p class="text-sm text-muted"><?= esc_html($meta) ?></p><?php endif; ?></div>
                <p class="font-semibold whitespace-nowrap"><?= esc_html(Settings::price($plan['price_month'] ?? 0)) ?> / <?php esc_html_e('mese', 'feesbee'); ?></p>
                <?= View::button($plan['cta'] ?? null, $featured ? 'btn-primary min-h-11' : 'btn-outline min-h-11', (string) $p['button'], Settings::registerUrl()) ?>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php if ($p['note'] !== '') : ?><p class="mt-3 text-sm text-muted"><?= esc_html((string) $p['note']) ?></p><?php endif; ?>
</section>
