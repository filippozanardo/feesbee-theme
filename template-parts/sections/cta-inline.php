<?php

/**
 * Sezione cta-inline — riquadro CTA da inserire dentro un articolo o una pagina lunga.
 *
 * @var array<string, mixed> $args  title, text, cta
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Stanchi di fatture scartate?',
    'text' => 'Con Feesbee controlli totali e dati prima di inviare allo SDI.',
    'cta' => null,
], $args);
?>
<aside class="mx-auto my-10 flex max-w-3xl flex-wrap items-center justify-between gap-6 rounded-2xl border border-honey-300 bg-honey-50 p-6 md:p-8">
    <div class="max-w-md"><p class="text-lg font-bold"><?= esc_html((string) $p['title']) ?></p><p class="mt-1 text-stone-text"><?= esc_html((string) $p['text']) ?></p></div>
    <?= View::button($p['cta'], 'btn-dark', 'Prova gratis', Settings::registerUrl()) ?>
</aside>
