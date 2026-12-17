<?php

/**
 * Sezione pricing-single — un solo piano/offerta in evidenza. Per landing di campagna.
 *
 * @var array<string, mixed> $args  eyebrow, title, price, period, text, cta, includes_title, includes (una per riga)
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'eyebrow' => '[Offerta]',
    'title' => 'Basic per forfettari',
    'price' => '4,99 €',
    'period' => '/ mese + IVA',
    'text' => "Oppure 53,99 € all'anno.",
    'cta' => null,
    'includes_title' => 'Incluso',
    'includes' => "130 fatture\nPreventivi, ordini, proforma, DDT\nClienti e fornitori\nReport e simulazione imposte\nPersonalizzazione documenti",
], $args);
?>
<section class="px-6 py-24">
    <div data-brut class="mx-auto grid max-w-5xl overflow-hidden rounded-[28px] border border-line bg-white md:grid-cols-2">
        <div class="p-8 md:p-12">
            <?php if ($p['eyebrow'] !== '') : ?><p class="eyebrow"><?= esc_html((string) $p['eyebrow']) ?></p><?php endif; ?>
            <h2 class="mt-3 text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
            <p class="mt-4"><span class="text-6xl font-extrabold tracking-tightest"><?= esc_html((string) $p['price']) ?></span> <span class="text-muted"><?= esc_html((string) $p['period']) ?></span></p>
            <?php if ($p['text'] !== '') : ?><p class="mt-2 text-stone-text"><?= esc_html((string) $p['text']) ?></p><?php endif; ?>
            <?= View::button($p['cta'], 'btn-primary mt-8 h-14 px-8 text-[17px]', 'Prova gratis 30 giorni', Settings::registerUrl()) ?>
        </div>
        <div class="bg-sand p-8 md:p-12">
            <p class="font-bold"><?= esc_html((string) $p['includes_title']) ?></p>
            <ul class="mt-4 space-y-3">
                <?php foreach (View::lines($p['includes']) as $item) : ?><li class="flex gap-3"><?= View::check() ?><?= esc_html($item) ?></li><?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
