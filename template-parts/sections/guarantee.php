<?php

/**
 * Sezione guarantee — rassicurazione accanto ai prezzi. Scrivi solo condizioni reali.
 *
 * @var array<string, mixed> $args  title, text
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Provi senza rischi',
    'text' => '30 giorni gratis senza carta. Se poi non rinnovi, i documenti caricati restano tuoi.',
], $args);
?>
<section class="mx-auto max-w-4xl px-6 py-12">
    <div class="flex flex-wrap items-center gap-6 rounded-2xl border-2 border-dashed border-honey-300 bg-honey-50 p-6 md:flex-nowrap md:p-8">
        <span class="flex size-16 shrink-0 items-center justify-center rounded-full bg-white text-honey-700" aria-hidden="true"><svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg></span>
        <div><h2 class="text-xl font-bold"><?= esc_html((string) $p['title']) ?></h2><p class="mt-1 text-stone-text"><?= esc_html((string) $p['text']) ?></p></div>
    </div>
</section>
