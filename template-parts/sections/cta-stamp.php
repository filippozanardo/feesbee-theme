<?php

/**
 * Sezione cta-stamp — chiusura con il timbro "PRONTA DA INVIARE" che si imprime quando la sezione entra.
 *
 * @var array<string, mixed> $args  stamp, text, cta
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'stamp' => 'Pronta da inviare',
    'text' => 'La tua prossima fattura. Prova Feesbee 30 giorni, senza carta.',
    'cta' => null,
], $args);
?>
<section class="mx-auto max-w-4xl px-6 py-24 text-center">
    <p class="py-6"><span class="stamp stamp-ink text-3xl md:text-5xl"><?= esc_html((string) $p['stamp']) ?></span></p>
    <p class="mx-auto mt-10 max-w-xl text-lg text-stone-text"><?= esc_html((string) $p['text']) ?></p>
    <?= View::button($p['cta'], 'btn-primary mt-8 h-14 px-8 text-[17px]', 'Prova gratis 30 giorni', Settings::registerUrl()) ?>
</section>
