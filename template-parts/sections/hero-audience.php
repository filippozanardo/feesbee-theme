<?php

/**
 * Sezione hero-audience — hero per pagine target con le "persone" a cui si rivolge come etichette.
 *
 * @var array<string, mixed> $args  title, text, primary, secondary, audience_label, audience (una per riga), breadcrumb
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Fatture e Sistema Tessera Sanitaria, nello stesso posto.',
    'text' => 'Registri le prestazioni, emetti la fattura e invii i dati al Sistema TS senza usare tre programmi diversi.',
    'primary' => null,
    'secondary' => null,
    'audience_label' => 'Pensato per',
    'audience' => "Medici\nDentisti\nPsicologi\nFisioterapisti\nAltri operatori sanitari",
    'breadcrumb' => true,
], $args);
?>
<section class="mx-auto max-w-7xl px-6 pt-10 pb-16 md:pt-14">
    <?php if ($p['breadcrumb']) : ?>
        <?php View::component('breadcrumb', ['current' => get_the_title()]); ?>
    <?php endif; ?>
    <div class="mt-10 grid items-end gap-10 lg:grid-cols-[1.4fr_1fr]">
        <div>
            <h1 class="text-4xl leading-[1.04] font-extrabold md:text-6xl"><?= View::headline((string) $p['title']) ?></h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-stone-text"><?= esc_html((string) $p['text']) ?></p>
            <div class="mt-8 flex flex-wrap gap-3">
                <?= View::button($p['primary'], 'btn-primary h-14 px-7 text-[17px]', 'Prova gratis 30 giorni', Settings::registerUrl()) ?>
                <?= View::button($p['secondary'], 'btn-outline h-14 px-7 text-[17px]', 'Vedi i prezzi', home_url('/prezzi/')) ?>
            </div>
        </div>
        <div data-brut class="rounded-2xl border border-line bg-white p-6">
            <p class="text-sm font-semibold text-muted"><?= esc_html((string) $p['audience_label']) ?></p>
            <ul class="mt-4 flex flex-wrap gap-2 text-[15px] font-semibold">
                <?php foreach (View::lines($p['audience']) as $who) : ?>
                    <li class="rounded-full bg-sand px-4 py-2"><?= esc_html($who) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
