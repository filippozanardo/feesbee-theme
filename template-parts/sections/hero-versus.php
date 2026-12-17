<?php

/**
 * Sezione hero-versus — hero per pagine "alternativa a…": due nomi a confronto e il motivo per cambiare.
 *
 * @var array<string, mixed> $args  eyebrow, title, competitor, competitor_text, feesbee_text, primary, secondary
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'eyebrow' => 'Alternativa a [Concorrente]',
    'title' => "Cerchi un'alternativa a [Concorrente]? Ecco perché scegliere Feesbee.",
    'competitor' => '[Concorrente]',
    'competitor_text' => '[Il limite principale, verificato e senza toni polemici.]',
    'feesbee_text' => '[Come lo risolve Feesbee.]',
    'primary' => null,
    'secondary' => null,
], $args);
?>
<section class="mx-auto max-w-7xl px-6 pt-14 pb-16 md:pt-20">
    <?php if ($p['eyebrow'] !== '') : ?><p class="eyebrow"><?= esc_html((string) $p['eyebrow']) ?></p><?php endif; ?>
    <h1 class="mt-4 max-w-4xl text-4xl leading-[1.04] font-extrabold md:text-6xl"><?= View::headline((string) $p['title']) ?></h1>
    <div class="mt-10 grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl border border-line bg-sand p-6"><p class="text-sm font-semibold text-muted"><?= esc_html((string) $p['competitor']) ?></p><p class="mt-2 text-lg"><?= esc_html((string) $p['competitor_text']) ?></p></div>
        <div data-brut class="rounded-2xl border-2 border-ink bg-white p-6"><p class="text-sm font-semibold text-honey-700">Feesbee</p><p class="mt-2 text-lg"><?= esc_html((string) $p['feesbee_text']) ?></p></div>
    </div>
    <div class="mt-8 flex flex-wrap gap-3">
        <?= View::button($p['primary'], 'btn-primary h-14 px-7 text-[17px]', 'Prova gratis 30 giorni', Settings::registerUrl()) ?>
        <?= View::button($p['secondary'], 'btn-outline h-14 px-7 text-[17px]', 'Portiamo noi i tuoi dati', home_url('/migrazione-dati/')) ?>
    </div>
</section>
