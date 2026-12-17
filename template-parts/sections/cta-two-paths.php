<?php

/**
 * Sezione cta-two-paths — due strade affiancate: prova da solo o parla con noi.
 *
 * @var array<string, mixed> $args  left_title, left_text, left_cta, right_title, right_text, right_cta
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'left_title' => 'Prova da solo',
    'left_text' => 'Ti registri in un minuto, 30 giorni gratis, nessuna carta.',
    'left_cta' => null,
    'right_title' => 'Parla con noi',
    'right_text' => 'Hai dubbi o arrivi da un altro software? Ti spieghiamo tutto e ti aiutiamo col passaggio.',
    'right_cta' => null,
], $args);
?>
<section class="mx-auto grid max-w-7xl gap-4 px-6 py-24 md:grid-cols-2">
    <div data-brut class="flex flex-col rounded-[24px] bg-ink p-8 text-paper md:p-10">
        <h2 class="text-3xl font-bold"><?= esc_html((string) $p['left_title']) ?></h2>
        <p class="mt-3 flex-1 text-lg text-muted-dark"><?= esc_html((string) $p['left_text']) ?></p>
        <?= View::button($p['left_cta'], 'btn-primary mt-8 self-start', 'Inizia gratis', Settings::registerUrl()) ?>
    </div>
    <div data-brut class="flex flex-col rounded-[24px] border border-line bg-white p-8 md:p-10">
        <h2 class="text-3xl font-bold"><?= esc_html((string) $p['right_title']) ?></h2>
        <p class="mt-3 flex-1 text-lg text-stone-text"><?= esc_html((string) $p['right_text']) ?></p>
        <?= View::button($p['right_cta'], 'btn-outline mt-8 self-start', 'Scrivici', home_url('/contatti/')) ?>
    </div>
</section>
