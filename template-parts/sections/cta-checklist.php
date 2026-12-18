<?php

/**
 * Sezione cta-checklist — CTA con la lista di cosa serve per iniziare.
 *
 * @var array<string, mixed> $args  title, cta, items (una per riga)
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Per iniziare ti servono solo *tre cose*',
    'cta' => null,
    'items' => "Un indirizzo email\nLa tua partita IVA\nCinque minuti",
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <div data-brut class="grid items-center gap-10 rounded-[28px] border border-line bg-white p-8 md:p-14 lg:grid-cols-2">
        <div><h2 class="text-4xl font-bold"><?= View::headline((string) $p['title']) ?></h2><?= View::button($p['cta'], 'btn-primary mt-8 h-14 px-8 text-[17px]', "Crea l'account", Settings::registerUrl()) ?></div>
        <ol class="space-y-4">
            <?php foreach (View::lines($p['items']) as $i => $item) : ?>
                <li class="flex items-center gap-4 rounded-xl bg-sand p-4"><span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-ink font-bold text-honey-400"><?= $i + 1 ?></span><?= esc_html($item) ?></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
