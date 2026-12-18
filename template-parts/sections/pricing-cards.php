<?php

/**
 * Sezione pricing-cards — tre piani con selettore mensile/annuale.
 * I piani arrivano da Feesbee → Piani e prezzi (opzioni ACF); se vuoti, i prezzi di feesbee.com.
 *
 * @var array<string, mixed> $args  title (*parola* = evidenziatore), text, heading (h1|h2), includes_title, includes (list<string>), note
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$props = View::props([
    'title' => 'Prezzi chiari, *niente sorprese*',
    'text' => '30 giorni gratis su ogni piano. Prezzi IVA esclusa.',
    'heading' => 'h2',
    'includes_title' => '',
    'includes' => [],
    'note' => '',
], $args);

$plans = Settings::get('plans', []);
if (!is_array($plans) || $plans === []) {
    $plans = [
        ['name' => 'Basic', 'description' => 'Per chi inizia o emette poche fatture al mese.', 'price_month' => 4.99, 'price_year' => 53.99, 'invoices' => '130 fatture', 'features' => '', 'highlighted' => false, 'cta' => null],
        ['name' => 'Premium', 'description' => 'Per professionisti e piccole attività con un flusso costante di clienti.', 'price_month' => 12.99, 'price_year' => 136.99, 'invoices' => '260 fatture', 'features' => '', 'highlighted' => true, 'cta' => null],
        ['name' => 'Advanced', 'description' => 'Per aziende con tante fatture e più persone al lavoro.', 'price_month' => 21.99, 'price_year' => 223.99, 'invoices' => '800 fatture', 'features' => '', 'highlighted' => false, 'cta' => null],
    ];
}
$euro = static fn (mixed $value): string => number_format_i18n((float) $value, 2) . ' €';
$lines = static fn (mixed $text): array => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text) ?: [])));
$includes = array_values(array_filter(array_map('trim', (array) $props['includes'])));
$heading = $props['heading'] === 'h1' ? 'h1' : 'h2';
// Le card stanno un livello sotto il titolo della sezione.
$cardTag = $heading === 'h1' ? 'h2' : 'h3';
?>
<section class="bg-sand px-6 py-24">
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <<?= $heading ?> class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $props['title']) ?></<?= $heading ?>>
                <?php if ($props['text'] !== '') : ?>
                    <p class="mt-3 text-lg text-stone-text"><?= esc_html((string) $props['text']) ?></p>
                <?php endif; ?>
            </div>
            <div class="inline-flex rounded-full border border-line bg-white p-1" role="group" aria-label="<?= esc_attr__('Periodo di fatturazione', 'feesbee') ?>">
                <button type="button" class="min-h-11 rounded-full px-5 font-semibold aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="true" data-billing="monthly"><?php esc_html_e('Mensile', 'feesbee'); ?></button>
                <button type="button" class="min-h-11 rounded-full px-5 font-semibold aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="false" data-billing="yearly"><?php esc_html_e('Annuale', 'feesbee'); ?></button>
            </div>
        </div>
        <div class="mt-10 grid gap-4 lg:grid-cols-3">
            <?php foreach ($plans as $plan) :
                $featured = !empty($plan['highlighted']);
                $cta = View::link($plan['cta'] ?? null) ?? ['url' => Settings::registerUrl(), 'title' => sprintf('Prova %s gratis', (string) $plan['name']), 'target' => ''];
                $monthly = $euro($plan['price_month'] ?? 0);
                $yearly = $euro($plan['price_year'] ?? 0);
                $muted = $featured ? 'text-muted-dark' : 'text-muted';
                ?>
                <div <?= $featured ? 'data-brut class="relative flex flex-col rounded-2xl bg-ink p-8 text-paper"' : 'class="card flex flex-col p-8"' ?>>
                    <<?= $cardTag ?> class="text-xl font-bold"><?= esc_html((string) $plan['name']) ?></<?= $cardTag ?>>
                    <?php if (($plan['description'] ?? '') !== '') : ?>
                        <p class="mt-2 <?= $featured ? 'text-muted-dark' : 'text-stone-text' ?>"><?= esc_html((string) $plan['description']) ?></p>
                    <?php endif; ?>
                    <p class="mt-6"><span class="text-5xl font-extrabold tracking-tightest" data-price-monthly="<?= esc_attr($monthly) ?>" data-price-yearly="<?= esc_attr($yearly) ?>"><?= esc_html($monthly) ?></span> <span class="<?= $muted ?>" data-period>/ mese</span></p>
                    <p class="mt-1 text-sm <?= $muted ?>"><?php esc_html_e('+ IVA', 'feesbee'); ?></p>
                    <a href="<?= esc_url($cta['url']) ?>" class="<?= $featured ? 'btn-primary' : 'btn-dark' ?> mt-6"<?= View::linkAttrs($cta) ?>><?= esc_html($cta['title']) ?></a>
                    <ul class="mt-7 space-y-2.5 text-[15px]">
                        <?php if (($plan['invoices'] ?? '') !== '') : ?>
                            <li class="font-semibold"><?= esc_html((string) $plan['invoices']) ?></li>
                        <?php endif; ?>
                        <?php foreach ($lines($plan['features'] ?? '') as $feature) : ?>
                            <li><?= esc_html($feature) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($includes !== []) : ?>
            <div class="card mt-4 p-8">
                <?php if ($props['includes_title'] !== '') : ?>
                    <<?= $cardTag ?> class="text-xl font-bold"><?= esc_html((string) $props['includes_title']) ?></<?= $cardTag ?>>
                <?php endif; ?>
                <ul class="mt-5 grid gap-3 text-[15px] sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($includes as $feature) : ?>
                        <li class="flex gap-3"><?php View::component('icon', ['name' => 'check', 'class' => 'mt-0.5 size-5 shrink-0 text-honey-700']); ?><?= esc_html($feature) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php if ($props['note'] !== '') : ?>
            <p class="mt-6 text-stone-text"><?= esc_html((string) $props['note']) ?></p>
        <?php endif; ?>
    </div>
</section>
